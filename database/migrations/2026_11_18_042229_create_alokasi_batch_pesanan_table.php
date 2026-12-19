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
        Schema::create('alokasi_batch_pesanan', function (Blueprint $table) {
            $table->id('id_alokasi');

            $table->foreignId('id_detail_pesanan')
                ->constrained('detail_pesanan', 'id_detail_pesanan')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('id_batch')
                ->constrained('batch_produk', 'id_batch')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->integer('jumlah_diambil');

            $table->timestamps();

            $table->unique(['id_detail_pesanan', 'id_batch']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alokasi_batch_pesanan');
    }
};