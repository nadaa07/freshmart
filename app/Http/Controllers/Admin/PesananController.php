<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Notifikasi;
use App\Models\User;
use App\Services\AlokasiStokService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class PesananController extends Controller
{
    /**
     * Menampilkan daftar seluruh pesanan pelanggan.
     */
    public function index(Request $request)
    {
        $query = Pesanan::with([
            'user',
            'pembayaran',
            'pengambilan',
        ])->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('kode_pesanan', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status_pesanan', $request->status);
        }

        if ($request->filled('metode_pembayaran')) {
            $query->whereHas('pembayaran', function ($paymentQuery) use ($request) {
                $paymentQuery->where(
                    'metode_pembayaran',
                    $request->metode_pembayaran
                );
            });
        }

        $pesanan = $query->paginate(10)->withQueryString();

        return view('admin.pesanan.index', compact('pesanan'));
    }

    /**
     * Menampilkan detail satu pesanan.
     */
    public function show($id)
    {
        $pesanan = Pesanan::with([
            'user',
            'detailPesanan.produk',
            'pembayaran',
            'pengambilan.petugas',
        ])->findOrFail($id);

        return view('admin.pesanan.show', compact('pesanan'));
    }

    /**
     * Menyetujui pembayaran transfer.
     * Stok dialokasikan menggunakan FEFO.
     */
    public function setujuiPembayaran(
        $id,
        AlokasiStokService $alokasiStok
    ) {
        try {
            DB::transaction(function () use ($id, $alokasiStok) {
                $pesanan = Pesanan::with('detailPesanan.produk')
                    ->lockForUpdate()
                    ->findOrFail($id);

                $pembayaran = $pesanan->pembayaran()
                    ->lockForUpdate()
                    ->first();

                if (
                    !$pembayaran ||
                    $pembayaran->metode_pembayaran !== 'transfer_bank'
                ) {
                    throw new Exception(
                        'Pesanan ini bukan pembayaran transfer.'
                    );
                }

                if (
                    $pesanan->status_pesanan !== 'menunggu_verifikasi' ||
                    $pembayaran->status_pembayaran !== 'menunggu_verifikasi'
                ) {
                    throw new Exception(
                        'Pembayaran tidak dalam status menunggu verifikasi.'
                    );
                }

                if (!$pembayaran->bukti_pembayaran) {
                    throw new Exception(
                        'Bukti pembayaran belum diunggah pelanggan.'
                    );
                }

                // Alokasikan stok sebelum pembayaran dinyatakan berhasil.
                $alokasiStok->alokasikanPesanan($pesanan);

                $pembayaran->update([
                    'status_pembayaran' => 'berhasil',
                ]);

                $pesanan->update([
                    'status_pesanan' => 'diproses',
                ]);

                // Notifikasi kepada pelanggan.
                Notifikasi::create([
                    'id_user' => $pesanan->id_user,
                    'judul' => 'Pembayaran Berhasil Diverifikasi',
                    'pesan' => 'Pembayaran untuk pesanan ' .
                        $pesanan->kode_pesanan .
                        ' telah berhasil diverifikasi. Pesanan kamu sedang diproses.',
                    'jenis_notifikasi' => 'pembayaran',
                    'sudah_dibaca' => false,
                ]);

                // Notifikasi kepada seluruh Staff Gudang.
                $daftarStaff = User::where('role', 'staff_gudang')->get();

                foreach ($daftarStaff as $staff) {
                    $staff->notifikasi()->create([
                        'judul' => 'Pesanan Baru Perlu Disiapkan',
                        'pesan' => 'Pesanan ' .
                            $pesanan->kode_pesanan .
                            ' telah disetujui pembayarannya dan perlu disiapkan.',
                        'jenis_notifikasi' => 'pesanan',
                    ]);
                }
            });

            return redirect()
                ->route('admin.pesanan.show', $id)
                ->with(
                    'success',
                    'Pembayaran berhasil disetujui dan stok telah dialokasikan.'
                );
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.pesanan.show', $id)
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Menolak pembayaran transfer.
     * Stok tidak dikurangi.
     */
    public function tolakPembayaran(Request $request, $id)
    {
        $validated = $request->validate([
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            DB::transaction(function () use ($id, $validated) {
                $pesanan = Pesanan::lockForUpdate()
                    ->findOrFail($id);

                $pembayaran = $pesanan->pembayaran()
                    ->lockForUpdate()
                    ->first();

                if (
                    !$pembayaran ||
                    $pembayaran->metode_pembayaran !== 'transfer_bank'
                ) {
                    throw new Exception(
                        'Pesanan ini bukan pembayaran transfer.'
                    );
                }

                if (
                    $pesanan->status_pesanan !== 'menunggu_verifikasi' ||
                    $pembayaran->status_pembayaran !== 'menunggu_verifikasi'
                ) {
                    throw new Exception(
                        'Pembayaran tidak dalam status menunggu verifikasi.'
                    );
                }

                $pembayaran->update([
                    'status_pembayaran' => 'ditolak',
                    'catatan' => $validated['catatan'] ?? null,
                ]);

                // Pelanggan dapat mengunggah ulang bukti pembayaran.
                $pesanan->update([
                    'status_pesanan' => 'menunggu_pembayaran',
                ]);

                // Notifikasi kepada pelanggan.
                Notifikasi::create([
                    'id_user' => $pesanan->id_user,
                    'judul' => 'Pembayaran Ditolak',
                    'pesan' => 'Pembayaran untuk pesanan ' .
                        $pesanan->kode_pesanan .
                        ' ditolak oleh Admin. ' .
                        'Catatan: ' .
                        ($validated['catatan'] ?? 'Silakan periksa bukti pembayaran dan unggah ulang.'),
                    'jenis_notifikasi' => 'pembayaran',
                    'sudah_dibaca' => false,
                ]);
            });

            return redirect()
                ->route('admin.pesanan.show', $id)
                ->with(
                    'success',
                    'Pembayaran berhasil ditolak. Pelanggan dapat mengunggah ulang bukti pembayaran.'
                );
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.pesanan.show', $id)
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Memulai pemrosesan pesanan COD.
     * Pembayaran tetap menunggu sampai pelanggan membayar
     * ketika mengambil pesanan.
     */
    public function prosesCod(
        $id,
        AlokasiStokService $alokasiStok
    ) {
        try {
            DB::transaction(function () use ($id, $alokasiStok) {
                $pesanan = Pesanan::with('detailPesanan.produk')
                    ->lockForUpdate()
                    ->findOrFail($id);

                $pembayaran = $pesanan->pembayaran()
                    ->lockForUpdate()
                    ->first();

                if (
                    !$pembayaran ||
                    $pembayaran->metode_pembayaran !== 'cod'
                ) {
                    throw new Exception(
                        'Pesanan ini bukan pembayaran COD.'
                    );
                }

                if (
                    $pesanan->status_pesanan !== 'menunggu_pembayaran' ||
                    $pembayaran->status_pembayaran !== 'menunggu'
                ) {
                    throw new Exception(
                        'Pesanan COD tidak dapat mulai diproses.'
                    );
                }

                // Alokasikan stok menggunakan metode FEFO.
                $alokasiStok->alokasikanPesanan($pesanan);

                // Status pembayaran tetap menunggu sampai dibayar
                // ketika pelanggan mengambil pesanan.
                $pesanan->update([
                    'status_pesanan' => 'diproses',
                ]);

                // Notifikasi kepada pelanggan.
                Notifikasi::create([
                    'id_user' => $pesanan->id_user,
                    'judul' => 'Pesanan Mulai Diproses',
                    'pesan' => 'Pesanan COD ' .
                        $pesanan->kode_pesanan .
                        ' sedang disiapkan oleh Staff Gudang.',
                    'jenis_notifikasi' => 'pesanan',
                    'sudah_dibaca' => false,
                ]);

                // Notifikasi kepada seluruh Staff Gudang.
                $daftarStaff = User::where('role', 'staff_gudang')->get();

                foreach ($daftarStaff as $staff) {
                    $staff->notifikasi()->create([
                        'judul' => 'Pesanan COD Baru Perlu Disiapkan',
                        'pesan' => 'Pesanan COD ' .
                            $pesanan->kode_pesanan .
                            ' telah mulai diproses dan perlu disiapkan.',
                        'jenis_notifikasi' => 'pesanan',
                    ]);
                }
            });

            return redirect()
                ->route('admin.pesanan.show', $id)
                ->with(
                    'success',
                    'Pesanan COD mulai diproses dan stok telah dialokasikan.'
                );
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.pesanan.show', $id)
                ->with('error', $e->getMessage());
        }
    }
}
