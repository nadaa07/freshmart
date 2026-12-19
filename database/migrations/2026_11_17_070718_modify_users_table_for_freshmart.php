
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
        Schema::table('users', function (Blueprint $table) {
            // Menyesuaikan nama kolom dengan ERD
            $table->renameColumn('id', 'id_user');
            $table->renameColumn('name', 'nama');

            // Menambahkan kolom FreshMart
            $table->string('no_telepon')->nullable()->after('email');
            $table->string('role')->default('pelanggan')->after('no_telepon');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Menghapus kolom tambahan
            $table->dropColumn(['no_telepon', 'role']);

            // Mengembalikan nama kolom semula
            $table->renameColumn('id_user', 'id');
            $table->renameColumn('nama', 'name');
        });
    }
};
