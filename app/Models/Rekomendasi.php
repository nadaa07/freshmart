<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rekomendasi extends Model
{
    protected $table = 'rekomendasi';

    protected $primaryKey = 'id_rekomendasi';

    protected $fillable = [
        'id_user',
        'jenis_rekomendasi',
        'keterangan',
        'tanggal_rekomendasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_rekomendasi' => 'datetime',
        ];
    }

    /**
     * Setiap rekomendasi dimiliki oleh satu pengguna.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id_user'
        );
    }

    /**
     * Satu rekomendasi dapat memiliki banyak detail produk.
     */
    public function detailRekomendasi(): HasMany
    {
        return $this->hasMany(
            DetailRekomendasi::class,
            'id_rekomendasi',
            'id_rekomendasi'
        );
    }
}
