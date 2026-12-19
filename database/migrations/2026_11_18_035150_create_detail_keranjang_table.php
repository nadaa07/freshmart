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
        Schema::create('detail_keranjang', function (Blueprint $table) {
            $table->id('id_detail_keranjang');

            $table->foreignId('id_keranjang')
                ->constrained('keranjang', 'id_keranjang')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignId('id_produk')
                ->constrained('produk', 'id_produk')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->integer('jumlah')->default(1);
            $table->decimal('subtotal', 12, 2);

            $table->timestamps();

            $table->unique(['id_keranjang', 'id_produk']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_keranjang');
    }
};