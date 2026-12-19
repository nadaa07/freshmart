<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DaftarBelanja extends Model
{
    protected $table = 'daftar_belanja';

    protected $primaryKey = 'id_daftar_belanja';

    protected $fillable = [
        'id_user',
        'nama_daftar',
        'deskripsi',
    ];

    /**
     * Setiap daftar belanja dimiliki oleh satu pengguna.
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
     * Satu daftar belanja memiliki banyak detail.
     */
    public function detailDaftarBelanja(): HasMany
    {
        return $this->hasMany(
            DetailDaftarBelanja::class,
            'id_daftar_belanja',
            'id_daftar_belanja'
        );
    }
}
