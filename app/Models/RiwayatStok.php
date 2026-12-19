<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatStok extends Model
{
    protected $table = 'riwayat_stok';

    protected $primaryKey = 'id_riwayat';

    protected $fillable = [
        'id_batch',
        'id_user',
        'jenis_transaksi',
        'jumlah',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'decimal:2',
        ];
    }

    public function batchProduk(): BelongsTo
    {
        return $this->belongsTo(
            BatchProduk::class,
            'id_batch',
            'id_batch'
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id_user'
        );
    }
}
