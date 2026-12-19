<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Menampilkan laporan FreshMart.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'tanggal_awal' => ['nullable', 'date'],
            'tanggal_akhir' => ['nullable', 'date', 'after_or_equal:tanggal_awal'],
        ]);

        // Periode laporan default: awal bulan sampai hari ini.
        $tanggalAwal = $validated['tanggal_awal']
            ?? now()->startOfMonth()->toDateString();

        $tanggalAkhir = $validated['tanggal_akhir']
            ?? now()->toDateString();

        $mulai = Carbon::parse($tanggalAwal)->startOfDay();
        $akhir = Carbon::parse($tanggalAkhir)->endOfDay();

        // Pesanan selesai dan pembayarannya berhasil.
        $queryPesanan = Pesanan::query()
            ->where('status_pesanan', 'selesai')
            ->whereHas('pembayaran', function ($query) {
                $query->where('status_pembayaran', 'berhasil');
            })
            ->whereBetween('created_at', [$mulai, $akhir]);

        // Total pendapatan.
        $totalPendapatan = (clone $queryPesanan)->sum('total_harga');

        // Jumlah pesanan selesai.
        $jumlahPesananSelesai = (clone $queryPesanan)->count();

        // Jumlah seluruh produk yang terjual.
        $jumlahProdukTerjual = DB::table('detail_pesanan')
            ->join('pesanan', 'detail_pesanan.id_pesanan', '=', 'pesanan.id_pesanan')
            ->join('pembayaran', 'pesanan.id_pesanan', '=', 'pembayaran.id_pesanan')
            ->where('pesanan.status_pesanan', 'selesai')
            ->where('pembayaran.status_pembayaran', 'berhasil')
            ->whereBetween('pesanan.created_at', [$mulai, $akhir])
            ->sum('detail_pesanan.jumlah');

        // Data penjualan harian untuk grafik.
        $penjualanHarian = DB::table('pesanan')
            ->join('pembayaran', 'pesanan.id_pesanan', '=', 'pembayaran.id_pesanan')
            ->where('pesanan.status_pesanan', 'selesai')
            ->where('pembayaran.status_pembayaran', 'berhasil')
            ->whereBetween('pesanan.created_at', [$mulai, $akhir])
            ->selectRaw('DATE(pesanan.created_at) as tanggal')
            ->selectRaw('SUM(pesanan.total_harga) as pendapatan')
            ->selectRaw('COUNT(pesanan.id_pesanan) as jumlah_pesanan')
            ->groupByRaw('DATE(pesanan.created_at)')
            ->orderBy('tanggal')
            ->get();

        // Produk terlaris.
        $produkTerlaris = DB::table('detail_pesanan')
            ->join('pesanan', 'detail_pesanan.id_pesanan', '=', 'pesanan.id_pesanan')
            ->join('pembayaran', 'pesanan.id_pesanan', '=', 'pembayaran.id_pesanan')
            ->join('produk', 'detail_pesanan.id_produk', '=', 'produk.id_produk')
            ->where('pesanan.status_pesanan', 'selesai')
            ->where('pembayaran.status_pembayaran', 'berhasil')
            ->whereBetween('pesanan.created_at', [$mulai, $akhir])
            ->select('produk.id_produk', 'produk.nama_produk')
            ->selectRaw('SUM(detail_pesanan.jumlah) as total_terjual')
            ->selectRaw('SUM(detail_pesanan.subtotal) as total_pendapatan')
            ->groupBy('produk.id_produk', 'produk.nama_produk')
            ->orderByDesc('total_terjual')
            ->limit(10)
            ->get();

        // Persediaan seluruh produk aktif berdasarkan stok batch.
        $produkStok = Produk::withSum('batchProduk', 'jumlah_tersedia')
            ->with('kategori')
            ->where('status', true)
            ->orderBy('nama_produk')
            ->get();

        // Jumlah pesanan berdasarkan status.
        $statusPesanan = [
            'menunggu_pembayaran' => 'Menunggu Pembayaran',
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'diproses' => 'Diproses',
            'siap_diambil' => 'Siap Diambil',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];

        $jumlahPesananPerStatus = Pesanan::query()
            ->whereBetween('created_at', [$mulai, $akhir])
            ->select('status_pesanan')
            ->selectRaw('COUNT(*) as jumlah')
            ->groupBy('status_pesanan')
            ->pluck('jumlah', 'status_pesanan');

        // Jumlah pesanan berdasarkan metode pembayaran.
        $jumlahPesananPerMetode = DB::table('pembayaran')
            ->join('pesanan', 'pembayaran.id_pesanan', '=', 'pesanan.id_pesanan')
            ->whereBetween('pesanan.created_at', [$mulai, $akhir])
            ->select('pembayaran.metode_pembayaran')
            ->selectRaw('COUNT(pembayaran.id_pembayaran) as jumlah')
            ->groupBy('pembayaran.metode_pembayaran')
            ->pluck('jumlah', 'metode_pembayaran');

        return view('admin.laporan.index', compact(
            'tanggalAwal',
            'tanggalAkhir',
            'totalPendapatan',
            'jumlahPesananSelesai',
            'jumlahProdukTerjual',
            'penjualanHarian',
            'produkTerlaris',
            'produkStok',
            'statusPesanan',
            'jumlahPesananPerStatus',
            'jumlahPesananPerMetode'
        ));
    }
}
