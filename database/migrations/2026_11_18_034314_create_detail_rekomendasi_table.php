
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
        Schema::create('detail_rekomendasi', function (Blueprint $table) {
            $table->id('id_detail_rekomendasi');

            // Relasi dengan tabel rekomendasi
            $table->foreignId('id_rekomendasi')
                  ->constrained('rekomendasi', 'id_rekomendasi')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            // Relasi dengan tabel produk
            $table->foreignId('id_produk')
                  ->constrained('produk', 'id_produk')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();

            // Informasi urutan dan skor rekomendasi
            $table->integer('urutan')->nullable();
            $table->decimal('skor_rekomendasi', 8, 2)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_rekomendasi');
    }
};
