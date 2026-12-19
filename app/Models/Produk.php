<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Produk extends Model
{
    protected $table = 'produk';

    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'id_kategori',
        'nama_produk',
        'deskripsi',
        'harga',
        'satuan',
        'gambar',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'status' => 'boolean',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(
            Kategori::class,
            'id_kategori',
            'id_kategori'
        );
    }

    public function batchProduk(): HasMany
    {
        return $this->hasMany(
            BatchProduk::class,
            'id_produk',
            'id_produk'
        );
    }

    public function riwayatStok(): HasManyThrough
    {
        return $this->hasManyThrough(
            RiwayatStok::class,
            BatchProduk::class,
            'id_produk',
            'id_batch',
            'id_produk',
            'id_batch'
        );
    }

    public function ulasan(): HasMany
    {
        return $this->hasMany(
            Ulasan::class,
            'id_produk',
            'id_produk'
        );
    }
}
