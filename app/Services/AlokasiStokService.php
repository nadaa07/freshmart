<?php

namespace App\Services;

use App\Models\AlokasiBatchPesanan;
use App\Models\BatchProduk;
use App\Models\DetailPesanan;
use App\Models\RiwayatStok;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Exception;

class AlokasiStokService
{
    /**
     * Mengalokasikan stok pesanan menggunakan metode FEFO.
     * Batch kedaluwarsa tidak boleh digunakan.
     * Batch tanpa tanggal kedaluwarsa tetap dapat digunakan
     * dengan urutan FIFO berdasarkan tanggal masuk.
     */
    public function alokasikan(DetailPesanan $detailPesanan): void
    {
        DB::transaction(function () use ($detailPesanan) {

            // Cegah alokasi ganda untuk detail pesanan yang sama.
            $detail = DetailPesanan::where(
                'id_detail_pesanan',
                $detailPesanan->id_detail_pesanan
            )->lockForUpdate()->firstOrFail();

            $sudahDialokasikan = AlokasiBatchPesanan::where(
                'id_detail_pesanan',
                $detail->id_detail_pesanan
            )->exists();

            if ($sudahDialokasikan) {
                return;
            }

            $sisaKebutuhan = (float) $detail->jumlah;

            // Ambil batch yang belum kedaluwarsa atau tidak memiliki
            // tanggal kedaluwarsa.
            // Batch dengan tanggal kedaluwarsa diprioritaskan (FEFO).
            // Batch tanpa tanggal kedaluwarsa mengikuti FIFO.
            $batchList = BatchProduk::where(
                'id_produk',
                $detail->id_produk
            )
                ->where('jumlah_tersedia', '>', 0)
                ->where(function ($query) {
                    $query->whereNull('tanggal_kedaluwarsa')
                        ->orWhereDate(
                            'tanggal_kedaluwarsa',
                            '>=',
                            Carbon::today()
                        );
                })
                ->orderByRaw('tanggal_kedaluwarsa IS NULL ASC')
                ->orderBy('tanggal_kedaluwarsa')
                ->orderBy('tanggal_masuk')
                ->orderBy('id_batch')
                ->lockForUpdate()
                ->get();

            $totalTersedia = (float) $batchList->sum('jumlah_tersedia');

            if ($totalTersedia < $sisaKebutuhan) {
                throw new Exception(
                    'Stok produk "' . $detail->produk->nama_produk .
                    '" tidak mencukupi. Stok batch yang masih berlaku: ' .
                    number_format($totalTersedia, 2, ',', '.') . '.'
                );
            }

            foreach ($batchList as $batch) {
                if ($sisaKebutuhan <= 0) {
                    break;
                }

                $stokBatch = (float) $batch->jumlah_tersedia;

                if ($stokBatch <= 0) {
                    continue;
                }

                $jumlahDiambil = min($stokBatch, $sisaKebutuhan);

                // Kurangi stok batch.
                $batch->jumlah_tersedia = $stokBatch - $jumlahDiambil;
                $batch->save();

                // Catat batch yang digunakan oleh pesanan.
                AlokasiBatchPesanan::create([
                    'id_detail_pesanan' => $detail->id_detail_pesanan,
                    'id_batch' => $batch->id_batch,
                    'jumlah_diambil' => $jumlahDiambil,
                ]);

                // Catat riwayat stok keluar.
                RiwayatStok::create([
                    'id_batch' => $batch->id_batch,
                    'id_user' => Auth::id(),
                    'jenis_transaksi' => 'keluar',
                    'jumlah' => $jumlahDiambil,
                ]);

                $sisaKebutuhan -= $jumlahDiambil;
            }

            if ($sisaKebutuhan > 0.000001) {
                throw new Exception(
                    'Alokasi stok gagal karena jumlah stok tidak mencukupi.'
                );
            }
        });
    }

    /**
     * Mengalokasikan seluruh detail produk dalam satu pesanan.
     */
    public function alokasikanPesanan($pesanan): void
    {
        DB::transaction(function () use ($pesanan) {

            $detailPesanan = DetailPesanan::where(
                'id_pesanan',
                $pesanan->id_pesanan
            )->with('produk')->get();

            foreach ($detailPesanan as $detail) {
                $this->alokasikan($detail);
            }
        });
    }
}
