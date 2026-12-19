<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function uploadBukti(Request $request, $id)
    {
        // Validasi file bukti pembayaran
        $validated = $request->validate([
            'bukti_pembayaran' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ], [
            'bukti_pembayaran.required' => 'Silakan pilih bukti pembayaran.',
            'bukti_pembayaran.image' => 'File harus berupa gambar.',
            'bukti_pembayaran.mimes' => 'Format file harus JPG, JPEG, atau PNG.',
            'bukti_pembayaran.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        // Cari pesanan milik pelanggan yang sedang login
        $pesanan = Pesanan::with('pembayaran')
            ->where('id_pesanan', $id)
            ->where('id_user', Auth::id())
            ->firstOrFail();

        $pembayaran = $pesanan->pembayaran;

        // Pastikan data pembayaran tersedia
        if (!$pembayaran) {
            return back()->with('error', 'Data pembayaran tidak ditemukan.');
        }

        // Bukti hanya berlaku untuk transfer bank/e-wallet
        if ($pembayaran->metode_pembayaran !== 'transfer_bank') {
            return back()->with('error', 'Pesanan ini tidak menggunakan transfer.');
        }

        // Hanya pembayaran menunggu atau ditolak yang boleh upload ulang
        if (!in_array($pembayaran->status_pembayaran, ['menunggu', 'ditolak'])) {
            return back()->with('error', 'Bukti pembayaran tidak dapat diunggah pada status ini.');
        }

        // Simpan file ke storage/app/public/bukti-pembayaran
        $fileBaru = $request->file('bukti_pembayaran')
            ->store('bukti-pembayaran', 'public');

        // Hapus bukti lama jika pelanggan mengunggah ulang
        if ($pembayaran->bukti_pembayaran) {
            Storage::disk('public')->delete(
                $pembayaran->bukti_pembayaran
            );
        }

        // Perbarui data pembayaran
        $pembayaran->update([
            'bukti_pembayaran' => $fileBaru,
            'status_pembayaran' => 'menunggu_verifikasi',
            'tanggal_pembayaran' => now(),
        ]);

        // Pesanan menunggu pemeriksaan admin
        $pesanan->update([
            'status_pesanan' => 'menunggu_verifikasi',
        ]);

        // Kirim notifikasi kepada seluruh Admin
        $daftarAdmin = User::where('role', 'admin')->get();

        foreach ($daftarAdmin as $admin) {
            $admin->notifikasi()->create([
                'judul' => 'Bukti Pembayaran Baru',
                'pesan' => 'Pelanggan telah mengunggah bukti pembayaran untuk pesanan #' . $pesanan->id_pesanan . '. Silakan periksa dan verifikasi pembayaran.',
                'jenis_notifikasi' => 'pembayaran',
            ]);
        }

        return redirect()
            ->route('pesanan.show', $pesanan->id_pesanan)
            ->with('success', 'Bukti pembayaran berhasil dikirim. Silakan tunggu verifikasi admin.');
    }
}
