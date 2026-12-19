<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailRekomendasi extends Model
{
    protected $table = 'detail_rekomendasi';

    protected $primaryKey = 'id_detail_rekomendasi';

    protected $fillable = [
        'id_rekomendasi',
        'id_produk',
        'urutan',
        'skor',
    ];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'skor' => 'decimal:2',
        ];
    }

    public function rekomendasi(): BelongsTo
    {
        return $this->belongsTo(
            Rekomendasi::class,
            'id_rekomendasi',
            'id_rekomendasi'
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
