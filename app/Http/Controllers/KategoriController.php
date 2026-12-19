<?php

namespace App\Http\Controllers;

use App\Models\Kategori;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::withCount([
            'produk' => function ($query) {
                $query->where('status', true);
            }
        ])->orderBy('nama_kategori')->get();

        return view('pelanggan.kategori', compact('kategori'));
    }
}