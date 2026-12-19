<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('riwayat_stok', function (Blueprint $table) {
            $table->dropForeign(['id_produk']);

            $table->dropColumn([
                'id_produk',
                'jenis_perubahan',
                'jumlah_perubahan',
                'stok_sebelum',
                'stok_sesudah',
                'keterangan',
            ]);

            $table->renameColumn('id_riwayat_stok', 'id_riwayat');
        });

        Schema::table('riwayat_stok', function (Blueprint $table) {
            $table->foreignId('id_batch')
                ->after('id_riwayat')
                ->constrained('batch_produk', 'id_batch')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('jenis_transaksi');
            $table->decimal('jumlah', 10, 2);
        });
    }

    public function down(): void
    {
        Schema::table('riwayat_stok', function (Blueprint $table) {
            $table->dropForeign(['id_batch']);

            $table->dropColumn([
                'id_batch',
                'jenis_transaksi',
                'jumlah',
            ]);

            $table->renameColumn('id_riwayat', 'id_riwayat_stok');
        });

        Schema::table('riwayat_stok', function (Blueprint $table) {
            $table->foreignId('id_produk')
                ->constrained('produk', 'id_produk')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->enum('jenis_perubahan', [
                'masuk',
                'keluar',
                'penyesuaian',
            ]);

            $table->integer('jumlah_perubahan');
            $table->integer('stok_sebelum');
            $table->integer('stok_sesudah');
            $table->text('keterangan')->nullable();
        });
    }
};
