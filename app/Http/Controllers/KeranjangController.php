<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\DetailKeranjang;
use App\Models\Produk;
use App\Models\BatchProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KeranjangController extends Controller
{
    /**
     * Menampilkan keranjang pelanggan.
     */
    public function index()
    {
        $keranjang = Keranjang::with('detailKeranjang.produk')
            ->where('id_user', Auth::id())
            ->first();

        return view('pelanggan.keranjang', compact('keranjang'));
    }

    /**
     * Menambahkan produk ke keranjang.
     */
    public function tambah(Request $request)
    {
        $request->validate([
            'id_produk' => ['required', 'integer', 'exists:produk,id_produk'],
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $namaProduk = DB::transaction(function () use ($request) {

            $produk = Produk::where('id_produk', $request->id_produk)
                ->where('status', true)
                ->lockForUpdate()
                ->first();

            if (!$produk) {
                throw ValidationException::withMessages([
                    'id_produk' => 'Produk tidak tersedia.',
                ]);
            }

            // Hitung total stok dari seluruh batch produk.
            $totalStok = BatchProduk::where('id_produk', $produk->id_produk)
                ->sum('jumlah_tersedia');

            $keranjang = Keranjang::firstOrCreate([
                'id_user' => Auth::id(),
            ]);

            // Periksa apakah produk sudah ada di keranjang.
            $detail = DetailKeranjang::where(
                'id_keranjang',
                $keranjang->id_keranjang
            )
                ->where('id_produk', $produk->id_produk)
                ->lockForUpdate()
                ->first();

            $jumlahSekarang = $detail ? (int) $detail->jumlah : 0;
            $jumlahBaru = $jumlahSekarang + (int) $request->jumlah;

            // Pastikan jumlah tidak melebihi stok tersedia.
            if ($jumlahBaru > $totalStok) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Jumlah produk melebihi stok yang tersedia. Stok saat ini: '
                        . number_format($totalStok, 2, ',', '.')
                        . ' ' . $produk->satuan . '.',
                ]);
            }

            if ($detail) {
                $detail->jumlah = $jumlahBaru;
                $detail->subtotal = $jumlahBaru * $produk->harga;
                $detail->save();
            } else {
                DetailKeranjang::create([
                    'id_keranjang' => $keranjang->id_keranjang,
                    'id_produk' => $produk->id_produk,
                    'jumlah' => $request->jumlah,
                    'subtotal' => $produk->harga * $request->jumlah,
                ]);
            }

            return $produk->nama_produk;
        });

        return back()->with(
            'success',
            $namaProduk . ' berhasil ditambahkan ke keranjang!'
        );
    }

    /**
     * Mengubah jumlah produk dalam keranjang.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($request, $id) {

            $detail = DetailKeranjang::whereHas('keranjang', function ($query) {
                $query->where('id_user', Auth::id());
            })
                ->where('id_detail_keranjang', $id)
                ->lockForUpdate()
                ->firstOrFail();

            $produk = Produk::where('id_produk', $detail->id_produk)
                ->where('status', true)
                ->lockForUpdate()
                ->first();

            if (!$produk) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Produk sudah tidak tersedia.',
                ]);
            }

            // Hitung total stok dari seluruh batch produk.
            $totalStok = BatchProduk::where('id_produk', $produk->id_produk)
                ->sum('jumlah_tersedia');

            // Pastikan jumlah baru tidak melebihi stok tersedia.
            if ($request->jumlah > $totalStok) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Jumlah produk melebihi stok yang tersedia. Stok saat ini: '
                        . number_format($totalStok, 2, ',', '.')
                        . ' ' . $produk->satuan . '.',
                ]);
            }

            $detail->jumlah = $request->jumlah;
            $detail->subtotal = $request->jumlah * $produk->harga;
            $detail->save();
        });

        return back()->with(
            'success',
            'Jumlah produk berhasil diperbarui.'
        );
    }

    /**
     * Menghapus produk dari keranjang.
     */
    public function hapus($id)
    {
        $detail = DetailKeranjang::whereHas('keranjang', function ($query) {
            $query->where('id_user', Auth::id());
        })
            ->where('id_detail_keranjang', $id)
            ->firstOrFail();

        $detail->delete();

        return back()->with(
            'success',
            'Produk berhasil dihapus dari keranjang.'
        );
    }
}
