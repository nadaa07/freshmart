<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    /**
     * Menampilkan daftar seluruh transaksi pembayaran.
     */
    public function index(Request $request)
    {
        $query = Pembayaran::with([
            'pesanan.user',
        ])->latest();

        // Pencarian berdasarkan kode pesanan atau nama pelanggan.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('pesanan', function ($pesananQuery) use ($search) {
                $pesananQuery->where('kode_pesanan', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        // Filter berdasarkan metode pembayaran.
        if ($request->filled('metode')) {
            $query->where('metode_pembayaran', $request->metode);
        }

        // Filter berdasarkan status pembayaran.
        if ($request->filled('status')) {
            $query->where('status_pembayaran', $request->status);
        }

        $pembayaran = $query->paginate(10)->withQueryString();

        return view('admin.pembayaran.index', compact('pembayaran'));
    }
}
