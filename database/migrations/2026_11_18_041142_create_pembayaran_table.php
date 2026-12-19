<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');

            $table->foreignId('id_pesanan')
                ->constrained('pesanan', 'id_pesanan')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->enum('metode_pembayaran', [
                'transfer_bank',
                'cod'
            ]);

            $table->decimal('jumlah_bayar', 12, 2);

            $table->enum('status_pembayaran', [
                'menunggu',
                'menunggu_verifikasi',
                'berhasil',
                'ditolak',
                'gagal'
            ])->default('menunggu');

            $table->string('bukti_pembayaran')->nullable();
            $table->timestamp('tanggal_pembayaran')->nullable();
            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->unique('id_pesanan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};