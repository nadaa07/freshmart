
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
        Schema::create('batch_produk', function (Blueprint $table) {
            $table->id('id_batch');

            // Relasi dengan tabel produk
            $table->foreignId('id_produk')
                  ->constrained('produk', 'id_produk')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();

            // Informasi batch produk
            $table->string('kode_batch')->unique();
            $table->integer('jumlah_masuk');
            $table->integer('stok_tersisa');
            $table->date('tanggal_masuk');
            $table->date('tanggal_kedaluwarsa');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batch_produk');
    }
};
