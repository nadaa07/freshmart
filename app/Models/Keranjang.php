<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Keranjang extends Model
{
    protected $table = 'keranjang';

    protected $primaryKey = 'id_keranjang';

    protected $fillable = [
        'id_user',
    ];

    /**
     * Setiap keranjang dimiliki oleh satu pengguna.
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
     * Satu keranjang dapat memiliki banyak detail produk.
     */
    public function detailKeranjang(): HasMany
    {
        return $this->hasMany(
            DetailKeranjang::class,
            'id_keranjang',
            'id_keranjang'
        );
    }
}
