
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
        Schema::create('riwayat_stok', function (Blueprint $table) {
            $table->id('id_riwayat_stok');

            // Relasi dengan tabel produk
            $table->foreignId('id_produk')
                  ->constrained('produk', 'id_produk')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();

            // Relasi dengan pengguna yang melakukan perubahan
            $table->foreignId('id_user')
                  ->constrained('users', 'id_user')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();

            // Detail perubahan stok
            $table->enum('jenis_perubahan', [
                'masuk',
                'keluar',
                'penyesuaian'
            ]);

            $table->integer('jumlah_perubahan');
            $table->integer('stok_sebelum');
            $table->integer('stok_sesudah');
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_stok');
    }
};
