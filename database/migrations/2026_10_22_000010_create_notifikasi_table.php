<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->bigIncrements('id_notifikasi');
            $table->unsignedInteger('id_user');
            $table->unsignedInteger('id_ticket')->nullable();
            $table->string('pesan', 255);
            $table->boolean('sudah_dibaca')->default(false);
            $table->dateTime('waktu_kirim')->useCurrent();

            $table->index(['id_user', 'sudah_dibaca'], 'idx_notif_user');
            $table->index('id_ticket', 'idx_notif_ticket');

            $table->foreign('id_user', 'fk_notif_user')->references('id_user')->on('users')->cascadeOnDelete();
            $table->foreign('id_ticket', 'fk_notif_ticket')->references('id_ticket')->on('tickets')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
    }
};
