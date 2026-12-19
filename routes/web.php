<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\BelanjaController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\KategoriController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\StokController;
use App\Http\Controllers\Admin\PesananController as AdminPesananController;
use App\Http\Controllers\Admin\PembayaranController as AdminPembayaranController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\PenggunaController as AdminPenggunaController;
use App\Http\Controllers\Admin\NotifikasiController as AdminNotifikasiController;

use App\Http\Controllers\StaffGudang\DashboardController as StaffDashboardController;
use App\Http\Controllers\StaffGudang\PesananController as StaffPesananController;
use App\Http\Controllers\StaffGudang\NotifikasiController as StaffNotifikasiController;

use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\LaporanController as OwnerLaporanController;
use App\Http\Controllers\Owner\StokController as OwnerStokController;

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PembayaranController;

use App\Http\Controllers\Pelanggan\DashboardController as PelangganDashboardController;
use App\Http\Controllers\Pelanggan\NotifikasiController;


// ==========================================
// HALAMAN UTAMA
// ==========================================

Route::get('/', [LandingPageController::class, 'index'])
    ->name('home');


// ==========================================
// ROUTE PENGUNJUNG (BELUM LOGIN)
// ==========================================

Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    // Registrasi
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

});


// ==========================================
// ROUTE STAFF GUDANG
// ==========================================

Route::middleware(['auth', 'staff'])
    ->prefix('staff')
    ->name('staff.')
    ->group(function () {

        Route::get('/dashboard', [StaffDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/pesanan', [StaffPesananController::class, 'index'])
            ->name('pesanan.index');

        Route::get('/persiapan', [StaffPesananController::class, 'persiapan'])
            ->name('persiapan.index');

        Route::post('/pesanan/{id}/mulai-persiapan', [StaffPesananController::class, 'mulaiPersiapan'])
            ->name('pesanan.mulai-persiapan');

        Route::get('/pesanan/{id}', [StaffPesananController::class, 'show'])
            ->name('pesanan.show');

        Route::post('/pesanan/{id}/siapkan', [StaffPesananController::class, 'siapkan'])
            ->name('pesanan.siapkan');

        Route::get('/pengambilan', [StaffPesananController::class, 'pengambilan'])
            ->name('pengambilan.index');

        Route::post('/pengambilan/konfirmasi', [StaffPesananController::class, 'konfirmasiPengambilan'])
            ->name('pengambilan.konfirmasi');


        // ======================================
        // NOTIFIKASI STAFF GUDANG
        // ======================================

        Route::get('/notifikasi', [StaffNotifikasiController::class, 'index'])
            ->name('notifikasi.index');

        Route::get('/notifikasi/terbaru', [StaffNotifikasiController::class, 'terbaru'])
            ->name('notifikasi.terbaru');

        Route::post('/notifikasi/{id}/baca', [StaffNotifikasiController::class, 'tandaiDibaca'])
            ->name('notifikasi.baca');

        Route::post('/notifikasi/baca-semua', [StaffNotifikasiController::class, 'tandaiSemuaDibaca'])
            ->name('notifikasi.baca-semua');

    });


// ==========================================
// ROUTE ADMIN
// ==========================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');


        // ======================================
        // NOTIFIKASI ADMIN
        // ======================================

        Route::get('/notifikasi', [AdminNotifikasiController::class, 'index'])
            ->name('notifikasi.index');

        Route::get('/notifikasi/terbaru', [AdminNotifikasiController::class, 'terbaru'])
            ->name('notifikasi.terbaru');

        Route::post('/notifikasi/{id}/baca', [AdminNotifikasiController::class, 'tandaiDibaca'])
            ->name('notifikasi.baca');

        Route::post('/notifikasi/baca-semua', [AdminNotifikasiController::class, 'tandaiSemuaDibaca'])
            ->name('notifikasi.baca-semua');


        // Kelola Produk
        Route::resource('produk', ProdukController::class)
            ->except(['show']);

        // Kelola Kategori
        Route::resource('kategori', AdminKategoriController::class)
            ->except(['show']);

        // Stok dan Batch
        Route::resource('stok', StokController::class)
            ->only(['index', 'create', 'store']);

        // Menampilkan daftar pembayaran
        Route::get('/pembayaran', [AdminPembayaranController::class, 'index'])
            ->name('pembayaran.index');

        // Menampilkan laporan FreshMart
        Route::get('/laporan', [AdminLaporanController::class, 'index'])
            ->name('laporan.index');


        // ======================================
        // KELOLA PENGGUNA
        // ======================================

        Route::get('/pengguna', [AdminPenggunaController::class, 'index'])
            ->name('pengguna.index');

        Route::get('/pengguna/create', [AdminPenggunaController::class, 'create'])
            ->name('pengguna.create');

        Route::post('/pengguna', [AdminPenggunaController::class, 'store'])
            ->name('pengguna.store');

        Route::get('/pengguna/{id}/edit', [AdminPenggunaController::class, 'edit'])
            ->name('pengguna.edit');

        Route::put('/pengguna/{id}', [AdminPenggunaController::class, 'update'])
            ->name('pengguna.update');

        Route::patch('/pengguna/{id}/status', [AdminPenggunaController::class, 'toggleStatus'])
            ->name('pengguna.toggle-status');


        // ======================================
        // KELOLA PESANAN
        // ======================================

        Route::get('/pesanan', [AdminPesananController::class, 'index'])
            ->name('pesanan.index');

        Route::post('/pesanan/{id}/setujui-pembayaran', [AdminPesananController::class, 'setujuiPembayaran'])
            ->name('pesanan.setujui-pembayaran');

        Route::post('/pesanan/{id}/tolak-pembayaran', [AdminPesananController::class, 'tolakPembayaran'])
            ->name('pesanan.tolak-pembayaran');

        Route::post('/pesanan/{id}/proses-cod', [AdminPesananController::class, 'prosesCod'])
            ->name('pesanan.proses-cod');

        Route::get('/pesanan/{id}', [AdminPesananController::class, 'show'])
            ->name('pesanan.show');

    });


// ==========================================
// ROUTE OWNER
// ==========================================

Route::middleware(['auth', 'owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {

        // Dashboard Owner
        Route::get('/dashboard', [OwnerDashboardController::class, 'index'])
            ->name('dashboard');

        // Laporan Penjualan Owner
        Route::get('/laporan', [OwnerLaporanController::class, 'index'])
            ->name('laporan.index');

        // Laporan Stok Owner
        Route::get('/stok', [OwnerStokController::class, 'index'])
            ->name('stok.index');

    });


// ==========================================
// ROUTE PUBLIK (TIDAK WAJIB LOGIN)
// ==========================================

// Kategori dan Belanja Produk
Route::get('/kategori', [KategoriController::class, 'index'])
    ->name('pelanggan.kategori');

Route::get('/belanja', [BelanjaController::class, 'index'])
    ->name('pelanggan.belanja');


// ==========================================
// ROUTE PENGGUNA YANG SUDAH LOGIN
// ==========================================

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // ======================================
    // DASHBOARD PELANGGAN
    // ======================================

    Route::get('/dashboard', [PelangganDashboardController::class, 'index'])
        ->name('dashboard');


    // ======================================
    // NOTIFIKASI PELANGGAN
    // ======================================

    Route::get('/notifikasi', [NotifikasiController::class, 'index'])
        ->name('notifikasi.index');

    // Route untuk mengambil notifikasi terbaru pada popup
    Route::get('/notifikasi/terbaru', [NotifikasiController::class, 'terbaru'])
        ->name('notifikasi.terbaru');

    Route::post('/notifikasi/{id}/baca', [NotifikasiController::class, 'tandaiDibaca'])
        ->name('notifikasi.baca');

    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'tandaiSemuaDibaca'])
        ->name('notifikasi.baca-semua');


    // ======================================
    // KERANJANG
    // ======================================

    Route::post('/keranjang/tambah', [KeranjangController::class, 'tambah'])
        ->name('keranjang.tambah');

    Route::get('/keranjang', [KeranjangController::class, 'index'])
        ->name('keranjang.index');

    Route::put('/keranjang/{id}', [KeranjangController::class, 'update'])
        ->name('keranjang.update');

    Route::delete('/keranjang/{id}', [KeranjangController::class, 'hapus'])
        ->name('keranjang.hapus');


    // ======================================
    // CHECKOUT
    // ======================================

    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');


    // ======================================
    // PESANAN SAYA (PELANGGAN)
    // ======================================

    Route::get('/pesanan-saya', [PesananController::class, 'index'])
        ->name('pesanan.index');

    Route::get('/pesanan-saya/{id}', [PesananController::class, 'show'])
        ->name('pesanan.show');


    // ======================================
    // PEMBAYARAN
    // ======================================

    Route::post('/pesanan-saya/{id}/bukti-pembayaran', [PembayaranController::class, 'uploadBukti'])
        ->name('pembayaran.upload');


    // ======================================
    // PROFIL SAYA
    // ======================================

    Route::get('/profil', [ProfileController::class, 'index'])
        ->name('profil.index');

    Route::put('/profil', [ProfileController::class, 'update'])
        ->name('profil.update');

    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])
        ->name('profil.password');

});
