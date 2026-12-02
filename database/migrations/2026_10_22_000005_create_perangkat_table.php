<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perangkat', function (Blueprint $table) {
            $table->increments('id_perangkat');
            $table->unsignedInteger('id_karyawan');
            $table->string('nama_perangkat', 100);
            $table->string('jenis', 50);
            $table->string('kode_aset', 50)->nullable()->unique('uq_perangkat_kode');
            $table->string('merek', 50)->nullable();
            $table->string('model', 50)->nullable();
            $table->string('nomor_seri', 100)->nullable()->unique('uq_perangkat_seri');
            $table->string('lokasi', 100)->nullable();

            // Dibutuhkan agar tickets dapat merujuk pasangan (perangkat, pemilik).
            $table->unique(['id_perangkat', 'id_karyawan'], 'uq_perangkat_pemilik');
            $table->index('id_karyawan', 'idx_perangkat_karyawan');

            $table->foreign('id_karyawan', 'fk_perangkat_karyawan')->references('id_user')->on('karyawan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perangkat');
    }
};
