<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;

class LandingPageController extends Controller
{
    public function index()
    {
        // Mengambil kategori aktif beserta jumlah produk aktif
        $kategori = Kategori::withCount([
            'produk' => function ($query) {
                $query->where('status', true);
            }
        ])
            ->where('status', true)
            ->orderBy('nama_kategori')
            ->take(6)
            ->get();

        // Mengambil produk aktif untuk ditampilkan
        $produk = Produk::with('kategori')
            ->where('status', true)
            ->latest('id_produk')
            ->take(8)
            ->get();

        return view('welcome', compact('kategori', 'produk'));
    }
}