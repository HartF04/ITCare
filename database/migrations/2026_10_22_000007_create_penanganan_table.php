<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penanganan', function (Blueprint $table) {
            $table->increments('id_penanganan');
            $table->unsignedInteger('id_ticket');
            $table->unsignedInteger('id_teknisi');
            $table->text('diagnosis');
            $table->text('tindakan_perbaikan')->nullable();
            $table->dateTime('waktu_catat')->useCurrent();

            $table->index('id_ticket', 'idx_penanganan_ticket');
            $table->index('id_teknisi', 'idx_penanganan_teknisi');

            $table->foreign('id_ticket', 'fk_penanganan_ticket')->references('id_ticket')->on('tickets');
            $table->foreign('id_teknisi', 'fk_penanganan_teknisi')->references('id_user')->on('teknisi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penanganan');
    }
};
