<?php

namespace App\Http\Controllers\StaffGudang;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Pengambilan;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    // Menampilkan pesanan yang belum disiapkan
    public function index(Request $request)
    {
        $query = Pesanan::with([
            'user',
            'detailPesanan.produk',
            'pembayaran',
            'pengambilan'
        ])->where('status_pesanan', 'diproses');

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('kode_pesanan', 'like', "%{$cari}%")
                    ->orWhereHas('user', function ($user) use ($cari) {
                        $user->where('nama', 'like', "%{$cari}%");
                    });
            });
        }

        $pesanan = $query
            ->orderBy('created_at', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('staff.pesanan.index', compact('pesanan'));
    }

    // Menampilkan daftar pesanan yang sedang disiapkan
    public function persiapan()
    {
        $pesanan = Pesanan::with([
            'user',
            'detailPesanan.produk',
            'pembayaran',
            'pengambilan'
        ])
            ->where('status_pesanan', 'sedang_disiapkan')
            ->orderBy('created_at', 'asc')
            ->paginate(10);

        return view('staff.pesanan.persiapan', compact('pesanan'));
    }

    // Menampilkan detail pesanan
    public function show($id)
    {
        $pesanan = Pesanan::with([
            'user',
            'detailPesanan.produk',
            'pembayaran',
            'pengambilan'
        ])->findOrFail($id);

        if (!in_array($pesanan->status_pesanan, [
            'diproses',
            'sedang_disiapkan'
        ])) {
            abort(404);
        }

        return view('staff.pesanan.show', compact('pesanan'));
    }

    // Memulai persiapan pesanan
    public function mulaiPersiapan($id)
    {
        $pesanan = Pesanan::findOrFail($id);

        if ($pesanan->status_pesanan !== 'diproses') {
            return redirect()
                ->route('staff.pesanan.index')
                ->with('error', 'Pesanan tidak dapat mulai disiapkan.');
        }

        DB::transaction(function () use ($pesanan) {
            $pesanan->update([
                'status_pesanan' => 'sedang_disiapkan',
            ]);

            Notifikasi::create([
                'id_user' => $pesanan->id_user,
                'judul' => 'Pesanan Sedang Disiapkan',
                'pesan' => 'Pesanan ' . $pesanan->kode_pesanan .
                    ' sedang disiapkan oleh Staff Gudang.',
                'jenis_notifikasi' => 'pesanan',
                'sudah_dibaca' => false,
            ]);
        });

        return redirect()
            ->route('staff.persiapan.index')
            ->with('success', 'Persiapan pesanan berhasil dimulai.');
    }

    // Menandai pesanan selesai disiapkan
    public function siapkan($id)
    {
        $pesanan = Pesanan::findOrFail($id);

        if ($pesanan->status_pesanan !== 'sedang_disiapkan') {
            return redirect()
                ->route('staff.persiapan.index')
                ->with('error', 'Pesanan belum berada dalam proses persiapan.');
        }

        DB::transaction(function () use ($pesanan) {
            $pesanan->update([
                'status_pesanan' => 'siap_diambil',
            ]);

            Notifikasi::create([
                'id_user' => $pesanan->id_user,
                'judul' => 'Pesanan Siap Diambil',
                'pesan' => 'Pesanan ' . $pesanan->kode_pesanan .
                    ' sudah selesai disiapkan dan siap diambil di FreshMart.',
                'jenis_notifikasi' => 'pengambilan',
                'sudah_dibaca' => false,
            ]);
        });

        return redirect()
            ->route('staff.persiapan.index')
            ->with('success', 'Pesanan berhasil disiapkan dan siap diambil pelanggan.');
    }

    // Menampilkan daftar pesanan yang siap diambil
    public function pengambilan(Request $request)
    {
        $query = Pesanan::with([
            'user',
            'detailPesanan.produk',
            'pembayaran',
            'pengambilan'
        ])->where('status_pesanan', 'siap_diambil');

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('kode_pesanan', 'like', "%{$cari}%")
                    ->orWhereHas('user', function ($user) use ($cari) {
                        $user->where('nama', 'like', "%{$cari}%");
                    });
            });
        }

        $pesanan = $query
            ->orderBy('created_at', 'asc')
            ->paginate(10)
            ->withQueryString();

        // Mengambil pesanan yang dipilih untuk dikonfirmasi
        $pesananDipilih = null;

        if ($request->filled('pilih')) {
            $pesananDipilih = Pesanan::with([
                'user',
                'detailPesanan.produk',
                'pembayaran',
                'pengambilan'
            ])
                ->where('status_pesanan', 'siap_diambil')
                ->find($request->pilih);
        }

        return view('staff.pesanan.pengambilan', compact(
            'pesanan',
            'pesananDipilih'
        ));
    }

    // Memverifikasi kode dan mengonfirmasi pengambilan pesanan
    public function konfirmasiPengambilan(Request $request)
    {
        $request->validate([
            'kode_pengambilan' => ['required', 'string', 'max:255'],
        ], [
            'kode_pengambilan.required' => 'Kode pengambilan wajib diisi.',
        ]);

        DB::transaction(function () use ($request) {

            $pengambilan = Pengambilan::where(
                'kode_pengambilan',
                $request->kode_pengambilan
            )->lockForUpdate()->first();

            if (!$pengambilan) {
                throw ValidationException::withMessages([
                    'kode_pengambilan' => 'Kode pengambilan tidak ditemukan.',
                ]);
            }

            $pesanan = Pesanan::with('pembayaran')
                ->where('id_pesanan', $pengambilan->id_pesanan)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $pesanan->status_pesanan !== 'siap_diambil' ||
                $pengambilan->status_pengambilan !== 'belum_diambil'
            ) {
                throw ValidationException::withMessages([
                    'kode_pengambilan' => 'Pesanan ini sudah diambil atau belum siap diambil.',
                ]);
            }

            $pembayaran = $pesanan->pembayaran;

            if (!$pembayaran) {
                throw ValidationException::withMessages([
                    'kode_pengambilan' => 'Data pembayaran pesanan tidak ditemukan.',
                ]);
            }

            // Jika pembayaran menggunakan COD
            if ($pembayaran->metode_pembayaran === 'cod') {

                if ($pembayaran->status_pembayaran !== 'menunggu') {
                    throw ValidationException::withMessages([
                        'kode_pengambilan' => 'Status pembayaran COD tidak sesuai.',
                    ]);
                }

                $pembayaran->update([
                    'status_pembayaran' => 'berhasil',
                    'tanggal_pembayaran' => now(),
                ]);

            // Jika pembayaran menggunakan transfer bank
            } elseif (
                $pembayaran->metode_pembayaran !== 'transfer_bank' ||
                $pembayaran->status_pembayaran !== 'berhasil'
            ) {
                throw ValidationException::withMessages([
                    'kode_pengambilan' => 'Pembayaran transfer belum berhasil diverifikasi Admin.',
                ]);
            }

            // Memperbarui data pengambilan
            $pengambilan->update([
                'status_pengambilan' => 'sudah_diambil',
                'tanggal_pengambilan' => now(),
                'id_petugas' => $request->user()->id_user,
            ]);

            // Menyelesaikan pesanan
            $pesanan->update([
                'status_pesanan' => 'selesai',
            ]);

            // Mengirim notifikasi kepada pelanggan
            Notifikasi::create([
                'id_user' => $pesanan->id_user,
                'judul' => 'Pesanan Berhasil Diambil',
                'pesan' => 'Pesanan ' . $pesanan->kode_pesanan .
                    ' telah berhasil diambil. Terima kasih telah berbelanja di FreshMart.',
                'jenis_notifikasi' => 'pengambilan',
                'sudah_dibaca' => false,
            ]);
        });

        return redirect()
            ->route('staff.pengambilan.index')
            ->with('success', 'Pengambilan pesanan berhasil dikonfirmasi.');
    }
}
