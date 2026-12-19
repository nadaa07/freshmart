<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    // Menampilkan seluruh produk
   public function index()
{
    $produk = Produk::with('kategori')
        ->withSum('batchProduk', 'jumlah_tersedia')
        ->orderByDesc('id_produk')
        ->paginate(10);

    return view('admin.produk.index', compact('produk'));
}

    // Menampilkan formulir tambah produk
    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('admin.produk.create', compact('kategori'));
    }

    // Menyimpan produk baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kategori' => [
                'required',
                'exists:kategori,id_kategori',
            ],
            'nama_produk' => [
                'required',
                'string',
                'max:255',
            ],
            'deskripsi' => [
                'nullable',
                'string',
            ],
            'harga' => [
                'required',
                'numeric',
                'min:0',
            ],
            'satuan' => [
                'required',
                'string',
                'max:50',
            ],
            'gambar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'status' => [
                'required',
                'boolean',
            ],
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('produk', 'public');
        }

        Produk::create($validated);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // Menampilkan formulir edit produk
    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('admin.produk.edit', compact('produk', 'kategori'));
    }

    // Memperbarui produk
    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $validated = $request->validate([
            'id_kategori' => [
                'required',
                'exists:kategori,id_kategori',
            ],
            'nama_produk' => [
                'required',
                'string',
                'max:255',
            ],
            'deskripsi' => [
                'nullable',
                'string',
            ],
            'harga' => [
                'required',
                'numeric',
                'min:0',
            ],
            'satuan' => [
                'required',
                'string',
                'max:50',
            ],
            'gambar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'status' => [
                'required',
                'boolean',
            ],
        ]);

        if ($request->hasFile('gambar')) {
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('produk', 'public');
        }

        $produk->update($validated);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // Menonaktifkan produk tanpa menghapus data permanen
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);

        $produk->update([
            'status' => false,
        ]);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil dinonaktifkan.');
    }
}
