<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['nama', 'email', 'no_telepon', 'password', 'role', 'status'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $primaryKey = 'id_user';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => 'boolean',
        ];
    }

    // Relasi dengan riwayat stok
    public function riwayatStok(): HasMany
    {
        return $this->hasMany(
            RiwayatStok::class,
            'id_user',
            'id_user'
        );
    }

    // Relasi dengan riwayat pencarian
    public function riwayatPencarian(): HasMany
    {
        return $this->hasMany(
            RiwayatPencarian::class,
            'id_user',
            'id_user'
        );
    }

    // Relasi dengan rekomendasi
    public function rekomendasi(): HasMany
    {
        return $this->hasMany(
            Rekomendasi::class,
            'id_user',
            'id_user'
        );
    }

    // Relasi dengan daftar belanja
    public function daftarBelanja(): HasMany
    {
        return $this->hasMany(
            DaftarBelanja::class,
            'id_user',
            'id_user'
        );
    }

    // Relasi dengan keranjang
    public function keranjang(): HasOne
    {
        return $this->hasOne(
            Keranjang::class,
            'id_user',
            'id_user'
        );
    }

    // Relasi dengan pesanan
    public function pesanan(): HasMany
    {
        return $this->hasMany(
            Pesanan::class,
            'id_user',
            'id_user'
        );
    }

    // Relasi dengan ulasan
    public function ulasan(): HasMany
    {
        return $this->hasMany(
            Ulasan::class,
            'id_user',
            'id_user'
        );
    }

    // Relasi dengan notifikasi
    public function notifikasi(): HasMany
    {
        return $this->hasMany(
            Notifikasi::class,
            'id_user',
            'id_user'
        );
    }

    // Relasi dengan pengambilan yang ditangani petugas
    public function pengambilanDitangani(): HasMany
    {
        return $this->hasMany(
            Pengambilan::class,
            'id_petugas',
            'id_user'
        );
    }
}
