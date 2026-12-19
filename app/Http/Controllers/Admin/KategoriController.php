<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KategoriController extends Controller
{
    // Menampilkan daftar kategori
    public function index()
    {
        $kategori = Kategori::withCount('produk')
            ->orderByDesc('id_kategori')
            ->paginate(10);

        return view('admin.kategori.index', compact('kategori'));
    }

    // Menampilkan formulir tambah kategori
    public function create()
    {
        return view('admin.kategori.create');
    }

    // Menyimpan kategori baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:255',
                'unique:kategori,nama_kategori',
            ],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'boolean'],
            'gambar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('kategori', 'public');
        }

        Kategori::create($validated);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Menampilkan formulir edit kategori
    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);

        return view('admin.kategori.edit', compact('kategori'));
    }

    // Memperbarui kategori
    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);

        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:255',
                'unique:kategori,nama_kategori,' . $kategori->id_kategori . ',id_kategori',
            ],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'boolean'],
            'gambar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika tersedia
            if ($kategori->gambar) {
                Storage::disk('public')->delete($kategori->gambar);
            }

            // Simpan gambar baru
            $validated['gambar'] = $request->file('gambar')
                ->store('kategori', 'public');
        }

        $kategori->update($validated);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    // Menonaktifkan kategori tanpa menghapus data
    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);

        $kategori->update([
            'status' => false,
        ]);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dinonaktifkan.');
    }
}
