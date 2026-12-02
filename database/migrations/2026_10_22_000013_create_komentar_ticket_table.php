<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('komentar_ticket', function (Blueprint $table) {
            $table->increments('id_komentar');
            $table->unsignedInteger('id_ticket');
            $table->unsignedInteger('id_user');
            $table->text('isi');
            $table->dateTime('waktu_komentar')->useCurrent();

            $table->index(['id_ticket', 'waktu_komentar'], 'idx_komentar_ticket');
            $table->index('id_user', 'idx_komentar_user');

            $table->foreign('id_ticket', 'fk_komentar_ticket')->references('id_ticket')->on('tickets');
            $table->foreign('id_user', 'fk_komentar_user')->references('id_user')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('komentar_ticket');
    }
};
