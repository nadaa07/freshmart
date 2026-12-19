<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\BatchProduk;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    /**
     * Menampilkan halaman checkout.
     */
    public function index()
    {
        $keranjang = Keranjang::with('detailKeranjang.produk')
            ->where('id_user', Auth::id())
            ->first();

        if (!$keranjang || $keranjang->detailKeranjang->isEmpty()) {
            return redirect()->route('keranjang.index')
                ->with('error', 'Keranjang kamu masih kosong.');
        }

        $total = $keranjang->detailKeranjang->sum(function ($detail) {
            return $detail->jumlah * $detail->produk->harga;
        });

        return view('pelanggan.checkout', compact('keranjang', 'total'));
    }

    /**
     * Menyimpan pesanan dan informasi pembayaran.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'metode_pembayaran' => [
                'required',
                'in:transfer_bank,cod',
            ],

            'kanal_pembayaran' => [
                'required_if:metode_pembayaran,transfer_bank',
                'nullable',
                'in:bca,bri,mandiri,bni,dana,gopay,ovo,shopeepay',
            ],

            'catatan' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $kodePengambilan = Str::upper(Str::random(8));

        try {
            $pesanan = DB::transaction(function () use (
                $validated,
                $kodePengambilan
            ) {
                $keranjang = Keranjang::where('id_user', Auth::id())
                    ->lockForUpdate()
                    ->first();

                if (!$keranjang) {
                    throw new \Exception('Keranjang tidak ditemukan.');
                }

                $detailKeranjang = $keranjang->detailKeranjang()
                    ->with('produk')
                    ->lockForUpdate()
                    ->get();

                if ($detailKeranjang->isEmpty()) {
                    throw new \Exception('Keranjang kamu masih kosong.');
                }

                $total = 0;

                // Memeriksa ketersediaan dan stok terbaru setiap produk
                foreach ($detailKeranjang as $detail) {
                    if (!$detail->produk || !$detail->produk->status) {
                        throw new \Exception(
                            'Ada produk yang sudah tidak tersedia. Periksa kembali keranjang kamu.'
                        );
                    }

                    // Menghitung stok terbaru dari seluruh batch produk
                    $totalStok = BatchProduk::where(
                        'id_produk',
                        $detail->id_produk
                    )->sum('jumlah_tersedia');

                    // Memastikan jumlah pesanan tidak melebihi stok terbaru
                    if ($detail->jumlah > $totalStok) {
                        throw new \Exception(
                            'Stok produk "' . $detail->produk->nama_produk .
                            '" tidak mencukupi. Stok tersedia saat ini: ' .
                            number_format($totalStok, 2, ',', '.') . ' ' .
                            $detail->produk->satuan .
                            '. Silakan perbarui keranjang kamu.'
                        );
                    }

                    $total += $detail->jumlah * $detail->produk->harga;
                }

                // Membuat pesanan
                $pesanan = Pesanan::create([
                    'id_user' => Auth::id(),
                    'kode_pesanan' => 'FM-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                    'total_harga' => $total,
                    'status_pesanan' => 'menunggu_pembayaran',
                    'catatan' => $validated['catatan'] ?? null,
                ]);

                // Menyimpan detail produk pesanan
                foreach ($detailKeranjang as $detail) {
                    DetailPesanan::create([
                        'id_pesanan' => $pesanan->id_pesanan,
                        'id_produk' => $detail->id_produk,
                        'jumlah' => $detail->jumlah,
                        'harga_satuan' => $detail->produk->harga,
                        'subtotal' => $detail->jumlah * $detail->produk->harga,
                    ]);
                }

                // Menyimpan informasi pembayaran
                Pembayaran::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'metode_pembayaran' => $validated['metode_pembayaran'],

                    'kanal_pembayaran' => $validated['metode_pembayaran'] === 'transfer_bank'
                        ? $validated['kanal_pembayaran']
                        : null,

                    'jumlah_bayar' => $total,
                    'status_pembayaran' => 'menunggu',
                ]);

                // Membuat kode pengambilan
                DB::table('pengambilan')->insert([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'kode_pengambilan' => $kodePengambilan,
                    'status_pengambilan' => 'belum_diambil',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Mengosongkan keranjang setelah pesanan berhasil dibuat
                $keranjang->detailKeranjang()->delete();

                return $pesanan;
            });

            return redirect()->route('pesanan.show', $pesanan->id_pesanan)
                ->with('success', 'Pesanan berhasil dibuat! Silakan lanjutkan pembayaran.')
                ->with('kode_pengambilan', $kodePengambilan);

        } catch (\Exception $e) {
            return redirect()->route('keranjang.index')
                ->with('error', $e->getMessage());
        }
    }
}
