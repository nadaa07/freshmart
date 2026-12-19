<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('riwayat_pencarian', function (Blueprint $table) {
            $table->foreignId('id_produk')
                ->nullable()
                ->after('id_user')
                ->constrained('produk', 'id_produk')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('riwayat_pencarian', function (Blueprint $table) {
            $table->dropForeign(['id_produk']);
            $table->dropColumn('id_produk');
        });
    }
};
