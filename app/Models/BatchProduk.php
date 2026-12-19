<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BatchProduk extends Model
{
    protected $table = 'batch_produk';

    protected $primaryKey = 'id_batch';

    protected $fillable = [
        'id_produk',
        'kode_batch',
        'tanggal_masuk',
        'tanggal_kedaluwarsa',
        'jumlah_tersedia',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
            'tanggal_kedaluwarsa' => 'date',
            'jumlah_tersedia' => 'decimal:2',
        ];
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(
            Produk::class,
            'id_produk',
            'id_produk'
        );
    }

    public function alokasiBatchPesanan(): HasMany
    {
        return $this->hasMany(
            AlokasiBatchPesanan::class,
            'id_batch',
            'id_batch'
        );
    }

    public function riwayatStok(): HasMany
    {
        return $this->hasMany(
            RiwayatStok::class,
            'id_batch',
            'id_batch'
        );
    }
}
