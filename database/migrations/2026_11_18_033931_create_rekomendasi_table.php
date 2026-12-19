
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
        Schema::create('rekomendasi', function (Blueprint $table) {
            $table->id('id_rekomendasi');

            // Relasi dengan tabel users
            $table->foreignId('id_user')
                  ->constrained('users', 'id_user')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            // Informasi rekomendasi
            $table->string('jenis_rekomendasi');
            $table->text('keterangan')->nullable();
            $table->dateTime('tanggal_rekomendasi');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekomendasi');
    }
};
