<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delay_ticket', function (Blueprint $table) {
            $table->increments('id_delay');
            $table->unsignedInteger('id_ticket');
            $table->unsignedInteger('id_teknisi');
            $table->enum('kategori_alasan', [
                'tugas_atasan', 'menunggu_vendor', 'menunggu_karyawan',
                'butuh_akses_izin', 'eskalasi', 'lainnya',
            ]);
            $table->string('catatan_alasan', 500);
            $table->dateTime('estimasi_dilanjutkan');
            $table->dateTime('waktu_mulai_delay')->useCurrent();
            $table->dateTime('waktu_selesai_delay')->nullable();

            $table->index('id_ticket', 'idx_delay_ticket');
            $table->index('id_teknisi', 'idx_delay_teknisi');
            $table->index(['waktu_selesai_delay', 'estimasi_dilanjutkan'], 'idx_delay_aktif');

            $table->foreign('id_ticket', 'fk_delay_ticket')->references('id_ticket')->on('tickets');
            $table->foreign('id_teknisi', 'fk_delay_teknisi')->references('id_user')->on('teknisi');
        });

        DB::statement(
            'ALTER TABLE delay_ticket ADD CONSTRAINT ck_delay_waktu
             CHECK (waktu_selesai_delay IS NULL OR waktu_selesai_delay >= waktu_mulai_delay)'
        );
        DB::statement(
            'ALTER TABLE delay_ticket ADD CONSTRAINT ck_delay_catatan
             CHECK (CHAR_LENGTH(TRIM(catatan_alasan)) > 0)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('delay_ticket');
    }
};
