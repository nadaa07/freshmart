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
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id('id_pesanan');

            $table->foreignId('id_user')
                ->constrained('users', 'id_user')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('kode_pesanan')->unique();
            $table->decimal('total_harga', 12, 2);

            $table->enum('status_pesanan', [
                'menunggu_pembayaran',
                'menunggu_verifikasi',
                'diproses',
                'siap_diambil',
                'selesai',
                'dibatalkan'
            ])->default('menunggu_pembayaran');

            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};