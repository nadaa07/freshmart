<?php

namespace App\Http\Controllers\StaffGudang;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;

class DashboardController extends Controller
{
    public function index()
    {
        // Pesanan yang perlu disiapkan Staff Gudang
        $pesananDiproses = Pesanan::where(
            'status_pesanan',
            'diproses'
        )->count();

        // Pesanan yang sudah siap diambil pelanggan
        $pesananSiapDiambil = Pesanan::where(
            'status_pesanan',
            'siap_diambil'
        )->count();

        // Pesanan yang sudah selesai diambil pelanggan
        $pesananSelesai = Pesanan::where(
            'status_pesanan',
            'selesai'
        )->count();

        // Total seluruh pesanan
        $totalPesanan = Pesanan::count();

        return view('staff.dashboard', compact(
            'pesananDiproses',
            'pesananSiapDiambil',
            'pesananSelesai',
            'totalPesanan'
        ));
    }
}
