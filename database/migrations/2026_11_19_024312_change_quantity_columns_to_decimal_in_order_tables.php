<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_pesanan', function (Blueprint $table) {
            $table->decimal('jumlah', 10, 2)->change();
        });

        Schema::table('alokasi_batch_pesanan', function (Blueprint $table) {
            $table->decimal('jumlah_diambil', 10, 2)->change();
        });
    }

    public function down(): void
    {
        Schema::table('detail_pesanan', function (Blueprint $table) {
            $table->integer('jumlah')->change();
        });

        Schema::table('alokasi_batch_pesanan', function (Blueprint $table) {
            $table->integer('jumlah_diambil')->change();
        });
    }
};
