<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlokasiBatchPesanan extends Model
{
    protected $table = 'alokasi_batch_pesanan';

    protected $primaryKey = 'id_alokasi';

    protected $fillable = [
        'id_detail_pesanan',
        'id_batch',
        'jumlah_diambil',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_diambil' => 'decimal:2',
        ];
    }

    /**
     * Alokasi batch terkait dengan satu detail pesanan.
     */
    public function detailPesanan(): BelongsTo
    {
        return $this->belongsTo(
            DetailPesanan::class,
            'id_detail_pesanan',
            'id_detail_pesanan'
        );
    }

    /**
     * Alokasi menggunakan satu batch produk.
     */
    public function batchProduk(): BelongsTo
    {
        return $this->belongsTo(
            BatchProduk::class,
            'id_batch',
            'id_batch'
        );
    }
}
