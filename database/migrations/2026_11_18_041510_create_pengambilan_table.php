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
        Schema::create('pengambilan', function (Blueprint $table) {
            $table->id('id_pengambilan');

            $table->foreignId('id_pesanan')
                ->constrained('pesanan', 'id_pesanan')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->string('kode_pengambilan')->unique();

            $table->enum('status_pengambilan', [
                'belum_diambil',
                'sudah_diambil'
            ])->default('belum_diambil');

            $table->timestamp('tanggal_pengambilan')->nullable();

            $table->foreignId('id_petugas')
                ->nullable()
                ->constrained('users', 'id_user')
                ->cascadeOnUpdate()
                ->nullOnDelete();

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
        Schema::dropIfExists('pengambilan');
    }
};