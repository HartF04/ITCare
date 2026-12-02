<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE users MODIFY role ENUM('karyawan','teknisi','superadmin') NOT NULL");

        Schema::table('users', function (Blueprint $table) {
            // Akun nonaktif tidak dapat masuk, tetapi riwayatnya tetap tersimpan.
            $table->boolean('is_aktif')->default(true)->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_aktif');
        });

        DB::table('users')->where('role', 'superadmin')->delete();
        DB::statement("ALTER TABLE users MODIFY role ENUM('karyawan','teknisi') NOT NULL");
    }
};
