<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('karyawan', function (Blueprint $table) {
            $table->unsignedInteger('id_user')->primary();
            $table->string('nip', 30)->unique('uq_karyawan_nip');
            $table->string('departemen', 100);

            $table->foreign('id_user', 'fk_karyawan_user')->references('id_user')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('karyawan');
    }
};
