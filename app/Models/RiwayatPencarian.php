<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatPencarian extends Model
{
    protected $table = 'riwayat_pencarian';

    protected $primaryKey = 'id_riwayat_pencarian';

    protected $fillable = [
        'id_user',
        'id_produk',
        'kata_kunci',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id_user'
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
