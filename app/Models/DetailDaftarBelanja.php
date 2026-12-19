<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailDaftarBelanja extends Model
{
    protected $table = 'detail_daftar_belanja';

    protected $primaryKey = 'id_detail_daftar_belanja';

    protected $fillable = [
        'id_daftar_belanja',
        'id_produk',
        'jumlah',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'status' => 'boolean',
        ];
    }

    public function daftarBelanja(): BelongsTo
    {
        return $this->belongsTo(
            DaftarBelanja::class,
            'id_daftar_belanja',
            'id_daftar_belanja'
        );
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(
            Produk::class,
            'id_produk',
            'id_produk'
        );
    }
}
