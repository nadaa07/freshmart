<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Pesanan yang sudah selesai dan pembayarannya berhasil
        $queryPesananSelesai = Pesanan::query()
            ->where('status_pesanan', 'selesai')
            ->whereHas('pembayaran', function ($query) {
                $query->where('status_pembayaran', 'berhasil');
            });

        // Ringkasan pendapatan dan pesanan
        $totalPendapatan = (clone $queryPesananSelesai)->sum('total_harga');

        $jumlahPesananSelesai = (clone $queryPesananSelesai)->count();

        // Jumlah produk aktif
        $jumlahProdukAktif = Produk::where('status', true)->count();

        // Jumlah seluruh produk yang terjual
        $jumlahProdukTerjual = DB::table('detail_pesanan')
            ->join('pesanan', 'detail_pesanan.id_pesanan', '=', 'pesanan.id_pesanan')
            ->join('pembayaran', 'pesanan.id_pesanan', '=', 'pembayaran.id_pesanan')
            ->where('pesanan.status_pesanan', 'selesai')
            ->where('pembayaran.status_pembayaran', 'berhasil')
            ->sum('detail_pesanan.jumlah');

        // Lima produk terlaris
        $produkTerlaris = DB::table('detail_pesanan')
            ->join('pesanan', 'detail_pesanan.id_pesanan', '=', 'pesanan.id_pesanan')
            ->join('pembayaran', 'pesanan.id_pesanan', '=', 'pembayaran.id_pesanan')
            ->join('produk', 'detail_pesanan.id_produk', '=', 'produk.id_produk')
            ->where('pesanan.status_pesanan', 'selesai')
            ->where('pembayaran.status_pembayaran', 'berhasil')
            ->select('produk.nama_produk')
            ->selectRaw('SUM(detail_pesanan.jumlah) as total_terjual')
            ->groupBy('produk.id_produk', 'produk.nama_produk')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        return view('owner.dashboard', compact(
            'totalPendapatan',
            'jumlahPesananSelesai',
            'jumlahProdukAktif',
            'jumlahProdukTerjual',
            'produkTerlaris'
        ));
    }
}
