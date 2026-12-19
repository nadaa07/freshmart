<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    /**
     * Menampilkan daftar notifikasi milik pelanggan.
     */
    public function index(Request $request)
    {
        $notifikasi = $request->user()
            ->notifikasi()
            ->latest()
            ->paginate(10);

        $jumlahBelumDibaca = $request->user()
            ->notifikasi()
            ->where('sudah_dibaca', false)
            ->count();

        return view('pelanggan.notifikasi.index', compact(
            'notifikasi',
            'jumlahBelumDibaca'
        ));
    }

    /**
     * Mengambil lima notifikasi terbaru yang belum dibaca
     * untuk ditampilkan sebagai popup.
     */
    public function terbaru(Request $request)
    {
        $user = $request->user();

        $notifikasi = $user->notifikasi()
            ->where('sudah_dibaca', false)
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id_notifikasi,
                    'judul' => $item->judul,
                    'pesan' => $item->pesan,
                    'waktu' => $item->created_at->diffForHumans(),
                ];
            });

        $jumlahBelumDibaca = $user->notifikasi()
            ->where('sudah_dibaca', false)
            ->count();

        return response()->json([
            'jumlahBelumDibaca' => $jumlahBelumDibaca,
            'notifikasi' => $notifikasi,
        ]);
    }

    /**
     * Menandai satu notifikasi sebagai sudah dibaca.
     */
    public function tandaiDibaca(Request $request, $id)
    {
        $notifikasi = $request->user()
            ->notifikasi()
            ->findOrFail($id);

        if (! $notifikasi->sudah_dibaca) {
            $notifikasi->update([
                'sudah_dibaca' => true,
                'tanggal_dibaca' => now(),
            ]);
        }

        return back()->with(
            'success',
            'Notifikasi berhasil ditandai sudah dibaca.'
        );
    }

    /**
     * Menandai seluruh notifikasi sebagai sudah dibaca.
     */
    public function tandaiSemuaDibaca(Request $request)
    {
        $request->user()
            ->notifikasi()
            ->where('sudah_dibaca', false)
            ->update([
                'sudah_dibaca' => true,
                'tanggal_dibaca' => now(),
            ]);

        return back()->with(
            'success',
            'Semua notifikasi berhasil ditandai sudah dibaca.'
        );
    }
}
