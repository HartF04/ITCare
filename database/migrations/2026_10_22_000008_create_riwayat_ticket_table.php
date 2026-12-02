<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_ticket', function (Blueprint $table) {
            $table->bigIncrements('id_riwayat');
            $table->unsignedInteger('id_ticket');
            $table->unsignedInteger('id_user');
            $table->enum('status_lama', ['open', 'in_progress', 'delayed', 'resolved', 'completed', 'cancelled'])
                ->nullable();
            $table->enum('status_baru', ['open', 'in_progress', 'delayed', 'resolved', 'completed', 'cancelled']);
            $table->string('catatan', 255)->nullable();
            $table->dateTime('waktu_perubahan')->useCurrent();

            $table->index(['id_ticket', 'waktu_perubahan'], 'idx_riwayat_ticket');
            $table->index('id_user', 'idx_riwayat_user');

            $table->foreign('id_ticket', 'fk_riwayat_ticket')->references('id_ticket')->on('tickets');
            $table->foreign('id_user', 'fk_riwayat_user')->references('id_user')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_ticket');
    }
};
