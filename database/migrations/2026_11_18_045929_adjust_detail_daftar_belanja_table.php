<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_daftar_belanja', function (Blueprint $table) {
            $table->foreignId('id_produk')
                ->nullable()
                ->after('id_daftar_belanja')
                ->constrained('produk', 'id_produk')
                ->nullOnDelete();

            $table->renameColumn('sudah_dibeli', 'status');
        });
    }

    public function down(): void
    {
        Schema::table('detail_daftar_belanja', function (Blueprint $table) {
            $table->renameColumn('status', 'sudah_dibeli');
            $table->dropForeign(['id_produk']);
            $table->dropColumn('id_produk');
        });
    }
};
