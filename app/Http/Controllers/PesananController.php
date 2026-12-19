<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    /**
     * Menampilkan daftar pesanan milik pelanggan.
     */
    public function index()
    {
        $pesanan = Pesanan::with([
            'detailPesanan.produk',
            'pembayaran',
            'pengambilan'
        ])
        ->where('id_user', Auth::id())
        ->latest('created_at')
        ->paginate(10);

        return view('pelanggan.pesanan', compact('pesanan'));
    }

    /**
     * Menampilkan detail satu pesanan.
     */
    public function show($id)
    {
        $pesanan = Pesanan::with([
            'detailPesanan.produk',
            'pembayaran',
            'pengambilan'
        ])
        ->where('id_user', Auth::id())
        ->where('id_pesanan', $id)
        ->firstOrFail();

        return view('pelanggan.detail-pesanan', compact('pesanan'));
    }
}
