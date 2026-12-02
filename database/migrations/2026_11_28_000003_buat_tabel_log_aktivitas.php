<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->bigIncrements('id_log');
            // id_user dikosongkan otomatis bila akun dihapus; nama_user tetap tersimpan sebagai arsip.
            $table->unsignedInteger('id_user')->nullable();
            $table->string('nama_user', 100)->nullable();
            $table->string('peran', 20)->nullable();
            $table->string('aksi', 30);
            $table->string('objek', 40)->nullable();
            $table->unsignedInteger('objek_id')->nullable();
            $table->string('objek_label', 150)->nullable();
            $table->string('deskripsi', 500);
            $table->json('perubahan')->nullable();
            $table->string('ip', 45)->nullable();
            $table->dateTime('waktu');

            $table->index('waktu', 'idx_log_waktu');
            $table->index(['aksi', 'waktu'], 'idx_log_aksi');
            $table->index(['objek', 'objek_id'], 'idx_log_objek');
            $table->index('id_user', 'idx_log_user');

            $table->foreign('id_user', 'fk_log_user')->references('id_user')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
    }
};
