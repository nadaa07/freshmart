<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_rekomendasi', function (Blueprint $table) {
            $table->renameColumn('skor_rekomendasi', 'skor');
        });
    }

    public function down(): void
    {
        Schema::table('detail_rekomendasi', function (Blueprint $table) {
            $table->renameColumn('skor', 'skor_rekomendasi');
        });
    }
};
