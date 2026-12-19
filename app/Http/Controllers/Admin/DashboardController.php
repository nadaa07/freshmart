<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\Pembayaran;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Produk::where('status', true)->count();

        $totalKategori = Kategori::count();

        $totalPesanan = Pesanan::count();

        $pembayaranMenunggu = Pembayaran::where(
            'status_pembayaran',
            'menunggu_verifikasi'
        )->count();

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalKategori',
            'totalPesanan',
            'pembayaranMenunggu'
        ));
    }
}
