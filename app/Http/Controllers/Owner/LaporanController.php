<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Validasi rentang tanggal laporan
        $validated = $request->validate([
            'tanggal_awal' => ['nullable', 'date'],
            'tanggal_akhir' => ['nullable', 'date', 'after_or_equal:tanggal_awal'],
        ]);

        // Default laporan: awal bulan sampai hari ini
        $tanggalAwal = $validated['tanggal_awal'] ?? now()->startOfMonth()->toDateString();
        $tanggalAkhir = $validated['tanggal_akhir'] ?? now()->toDateString();

        $mulai = Carbon::parse($tanggalAwal)->startOfDay();
        $akhir = Carbon::parse($tanggalAkhir)->endOfDay();

        // Pesanan selesai dengan pembayaran berhasil
        $queryPesanan = Pesanan::query()
            ->where('status_pesanan', 'selesai')
            ->whereHas('pembayaran', function ($query) {
                $query->where('status_pembayaran', 'berhasil');
            })
            ->whereBetween('created_at', [$mulai, $akhir]);

        // Ringkasan pendapatan dan pesanan
        $totalPendapatan = (clone $queryPesanan)->sum('total_harga');

        $jumlahPesananSelesai = (clone $queryPesanan)->count();

        // Jumlah produk terjual
        $jumlahProdukTerjual = DB::table('detail_pesanan')
            ->join('pesanan', 'detail_pesanan.id_pesanan', '=', 'pesanan.id_pesanan')
            ->join('pembayaran', 'pesanan.id_pesanan', '=', 'pembayaran.id_pesanan')
            ->where('pesanan.status_pesanan', 'selesai')
            ->where('pembayaran.status_pembayaran', 'berhasil')
            ->whereBetween('pesanan.created_at', [$mulai, $akhir])
            ->sum('detail_pesanan.jumlah');

        // Data penjualan harian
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

        // Sepuluh produk terlaris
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

        return view('owner.laporan.index', compact(
            'tanggalAwal',
            'tanggalAkhir',
            'totalPendapatan',
            'jumlahPesananSelesai',
            'jumlahProdukTerjual',
            'penjualanHarian',
            'produkTerlaris'
        ));
    }
}
