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
        Schema::create('detail_daftar_belanja', function (Blueprint $table) {
            $table->id('id_detail_daftar_belanja');

            $table->foreignId('id_daftar_belanja')
                ->constrained('daftar_belanja', 'id_daftar_belanja')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->string('nama_produk');
            $table->integer('jumlah')->default(1);
            $table->boolean('sudah_dibeli')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_daftar_belanja');
    }
};