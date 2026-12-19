<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Rekomendasi;
use App\Models\DetailRekomendasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Menampilkan kategori beserta jumlah produk aktif.
        $kategori = Kategori::withCount([
            'produk' => function ($query) {
                $query->where('status', true);
            }
        ])
            ->orderBy('nama_kategori')
            ->get();

        // Mengambil produk yang pernah dibeli
        // dari pesanan selesai dan pembayaran berhasil.
        $riwayatProduk = DB::table('detail_pesanan')
            ->join(
                'pesanan',
                'detail_pesanan.id_pesanan',
                '=',
                'pesanan.id_pesanan'
            )
            ->join(
                'pembayaran',
                'pesanan.id_pesanan',
                '=',
                'pembayaran.id_pesanan'
            )
            ->join(
                'produk',
                'detail_pesanan.id_produk',
                '=',
                'produk.id_produk'
            )
            ->where('pesanan.id_user', $userId)
            ->where('pesanan.status_pesanan', 'selesai')
            ->where('pembayaran.status_pembayaran', 'berhasil')
            ->where('produk.status', true)
            ->select(
                'produk.id_produk',
                'produk.id_kategori',
                DB::raw('SUM(detail_pesanan.jumlah) as total_dibeli')
            )
            ->groupBy(
                'produk.id_produk',
                'produk.id_kategori'
            )
            ->get();

        // Secara default belum ada rekomendasi personal.
        $daftarRekomendasi = collect();
        $keteranganRekomendasi = null;

        if ($riwayatProduk->isNotEmpty()) {

            // Menghitung total pembelian setiap kategori.
            $kategoriFavorit = $riwayatProduk
                ->groupBy('id_kategori')
                ->map(function ($produkKategori) {
                    return $produkKategori->sum('total_dibeli');
                })
                ->sortDesc();

            // Mengambil produk yang pernah dibeli.
            $produkPernahDibeli = $riwayatProduk
                ->pluck('id_produk')
                ->all();

            // Mencari produk aktif dari kategori favorit,
            // tetapi belum pernah dibeli pelanggan.
            $calonRekomendasi = Produk::with('kategori')
                ->where('status', true)
                ->whereNotIn('id_produk', $produkPernahDibeli)
                ->whereIn('id_kategori', $kategoriFavorit->keys())
                ->whereHas('batchProduk', function ($query) {
                    $query->where('jumlah_tersedia', '>', 0)
                        ->where(function ($subQuery) {
                            $subQuery->whereNull('tanggal_kedaluwarsa')
                                ->orWhereDate(
                                    'tanggal_kedaluwarsa',
                                    '>=',
                                    now()->toDateString()
                                );
                        });
                })
                ->get();

            // Menghitung skor berdasarkan kebiasaan belanja.
            $daftarRekomendasi = $calonRekomendasi
                ->map(function ($produk) use ($kategoriFavorit) {
                    $produk->skor_rekomendasi =
                        (float) ($kategoriFavorit[$produk->id_kategori] ?? 0);

                    return $produk;
                })
                ->sortByDesc('skor_rekomendasi')
                ->take(8)
                ->values();

            if ($daftarRekomendasi->isNotEmpty()) {

                DB::transaction(function () use (
                    $userId,
                    $daftarRekomendasi
                ) {
                    // Menghapus rekomendasi lama milik pelanggan.
                    Rekomendasi::where('id_user', $userId)
                        ->where('jenis_rekomendasi', 'riwayat_pembelian')
                        ->delete();

                    // Membuat rekomendasi terbaru.
                    $rekomendasi = Rekomendasi::create([
                        'id_user' => $userId,
                        'jenis_rekomendasi' => 'riwayat_pembelian',
                        'keterangan' => 'Rekomendasi berdasarkan riwayat pembelian pelanggan.',
                        'tanggal_rekomendasi' => now(),
                    ]);

                    foreach ($daftarRekomendasi as $index => $produk) {
                        DetailRekomendasi::create([
                            'id_rekomendasi' => $rekomendasi->id_rekomendasi,
                            'id_produk' => $produk->id_produk,
                            'urutan' => $index + 1,
                            'skor' => $produk->skor_rekomendasi,
                        ]);
                    }
                });

                $keteranganRekomendasi =
                    'Produk pilihan berdasarkan kategori yang sering kamu beli.';
            } else {
                $keteranganRekomendasi =
                    'Belum ada produk lain yang tersedia sesuai riwayat belanjamu.';
            }
        }

        return view('dashboard', compact(
            'kategori',
            'daftarRekomendasi',
            'keteranganRekomendasi'
        ));
    }
}
