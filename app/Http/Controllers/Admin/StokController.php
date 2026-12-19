<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BatchProduk;
use App\Models\Produk;
use App\Models\RiwayatStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StokController extends Controller
{
    /**
     * Menampilkan stok produk dan daftar batch.
     */
    public function index()
    {
        $produk = Produk::withSum('batchProduk', 'jumlah_tersedia')
            ->with('kategori')
            ->orderBy('nama_produk')
            ->paginate(10);

        $batch = BatchProduk::with('produk')
            ->orderByRaw('tanggal_kedaluwarsa IS NULL ASC')
            ->orderBy('tanggal_kedaluwarsa')
            ->paginate(10, ['*'], 'batch_page');

        $totalStok = BatchProduk::sum('jumlah_tersedia');

        $batchHampirKedaluwarsa = BatchProduk::with('produk')
            ->whereNotNull('tanggal_kedaluwarsa')
            ->whereDate('tanggal_kedaluwarsa', '<=', now()->addDays(30))
            ->whereDate('tanggal_kedaluwarsa', '>=', now())
            ->orderBy('tanggal_kedaluwarsa')
            ->get();

        $riwayat = RiwayatStok::with(['batchProduk.produk', 'user'])
            ->latest('id_riwayat')
            ->take(10)
            ->get();

        return view('admin.stok.index', compact(
            'produk',
            'batch',
            'totalStok',
            'batchHampirKedaluwarsa',
            'riwayat'
        ));
    }

    /**
     * Menampilkan form penambahan batch.
     */
    public function create()
    {
        $produk = Produk::where('status', true)
            ->orderBy('nama_produk')
            ->get();

        return view('admin.stok.create', compact('produk'));
    }

    /**
     * Menyimpan batch baru dan mencatat stok masuk.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_produk' => [
                'required',
                'exists:produk,id_produk'
            ],
            'kode_batch' => [
                'required',
                'string',
                'max:255',
                'unique:batch_produk,kode_batch'
            ],
            'jumlah_tersedia' => [
                'required',
                'numeric',
                'gt:0'
            ],
            'tanggal_masuk' => [
                'required',
                'date'
            ],
            'tanggal_kedaluwarsa' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_masuk'
            ],
        ], [
            'id_produk.required' => 'Produk wajib dipilih.',
            'kode_batch.unique' => 'Kode batch sudah digunakan.',
            'jumlah_tersedia.gt' => 'Jumlah stok harus lebih dari 0.',
            'tanggal_kedaluwarsa.after_or_equal' => 'Tanggal kedaluwarsa tidak boleh sebelum tanggal masuk.',
        ]);

        DB::transaction(function () use ($validated) {
            $batch = BatchProduk::create($validated);

            RiwayatStok::create([
                'id_batch' => $batch->id_batch,
                'id_user' => Auth::user()->id_user,
                'jenis_transaksi' => 'masuk',
                'jumlah' => $validated['jumlah_tersedia'],
            ]);
        });

        return redirect()
            ->route('admin.stok.index')
            ->with('success', 'Batch stok berhasil ditambahkan.');
    }
}
