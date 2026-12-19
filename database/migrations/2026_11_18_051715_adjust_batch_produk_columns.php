<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('batch_produk', function (Blueprint $table) {
            $table->dropColumn('jumlah_masuk');

            $table->decimal('jumlah_tersedia', 10, 2)->change();
        });
    }

    public function down(): void
    {
        Schema::table('batch_produk', function (Blueprint $table) {
            $table->integer('jumlah_tersedia')->change();

            $table->integer('jumlah_masuk')->default(0);
        });
    }
};
