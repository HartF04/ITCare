<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lampiran_ticket', function (Blueprint $table) {
            $table->increments('id_lampiran');
            $table->unsignedInteger('id_ticket');
            $table->unsignedInteger('id_user');
            $table->string('nama_file', 255);
            $table->string('path_file', 255);
            $table->string('tipe_mime', 100);
            $table->unsignedInteger('ukuran_byte');
            $table->dateTime('waktu_unggah')->useCurrent();

            $table->index('id_ticket', 'idx_lampiran_ticket');
            $table->index('id_user', 'idx_lampiran_user');

            $table->foreign('id_ticket', 'fk_lampiran_ticket')->references('id_ticket')->on('tickets');
            $table->foreign('id_user', 'fk_lampiran_user')->references('id_user')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lampiran_ticket');
    }
};
