<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengambilan extends Model
{
    protected $table = 'pengambilan';

    protected $primaryKey = 'id_pengambilan';

    protected $fillable = [
        'id_pesanan',
        'kode_pengambilan',
        'status_pengambilan',
        'tanggal_pengambilan',
        'id_petugas',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengambilan' => 'datetime',
        ];
    }

    /**
     * Setiap data pengambilan terkait dengan satu pesanan.
     */
    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(
            Pesanan::class,
            'id_pesanan',
            'id_pesanan'
        );
    }

    /**
     * Petugas yang memproses pengambilan pesanan.
     */
    public function petugas(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_petugas',
            'id_user'
        );
    }
}
