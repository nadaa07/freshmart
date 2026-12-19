<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE pesanan
            MODIFY status_pesanan ENUM(
                'menunggu_pembayaran',
                'menunggu_verifikasi',
                'diproses',
                'sedang_disiapkan',
                'siap_diambil',
                'selesai',
                'dibatalkan'
            ) NOT NULL DEFAULT 'menunggu_pembayaran'
        ");
    }

    public function down(): void
    {
        DB::table('pesanan')
            ->where('status_pesanan', 'sedang_disiapkan')
            ->update(['status_pesanan' => 'diproses']);

        DB::statement("
            ALTER TABLE pesanan
            MODIFY status_pesanan ENUM(
                'menunggu_pembayaran',
                'menunggu_verifikasi',
                'diproses',
                'siap_diambil',
                'selesai',
                'dibatalkan'
            ) NOT NULL DEFAULT 'menunggu_pembayaran'
        ");
    }
};
