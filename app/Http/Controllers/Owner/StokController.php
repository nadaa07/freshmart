<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\BatchProduk;
use App\Models\Produk;

class StokController extends Controller
{
    public function index()
    {
        // Mengambil seluruh produk aktif beserta total stok batch.
        $produkStok = Produk::withSum('batchProduk', 'jumlah_tersedia')
            ->with('kategori')
            ->where('status', true)
            ->orderBy('nama_produk')
            ->get();

        // Menghitung ringkasan stok.
        $jumlahProdukAktif = $produkStok->count();

        $totalStok = BatchProduk::whereHas('produk', function ($query) {
            $query->where('status', true);
        })->sum('jumlah_tersedia');

        $jumlahBatch = BatchProduk::whereHas('produk', function ($query) {
            $query->where('status', true);
        })->count();

        // Mengambil rincian batch untuk produk aktif.
        $daftarBatch = BatchProduk::with('produk.kategori')
            ->whereHas('produk', function ($query) {
                $query->where('status', true);
            })
            ->orderBy('tanggal_kedaluwarsa')
            ->orderBy('tanggal_masuk')
            ->get();

        return view('owner.stok.index', compact(
            'produkStok',
            'jumlahProdukAktif',
            'totalStok',
            'jumlahBatch',
            'daftarBatch'
        ));
    }
}
