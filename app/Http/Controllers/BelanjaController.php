<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BelanjaController extends Controller
{
    public function index(Request $request)
    {
       $query = Produk::with('kategori')
    ->withSum('batchProduk', 'jumlah_tersedia')
    ->where('status', true);

        // Pencarian produk
        if ($request->filled('cari')) {
            $query->where('nama_produk', 'like', '%' . $request->cari . '%');
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        $produk = $query->latest('id_produk')
            ->paginate(12)
            ->withQueryString();

        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('pelanggan.belanja', compact('produk', 'kategori'));
    }
}
