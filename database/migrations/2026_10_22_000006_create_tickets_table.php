<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->increments('id_ticket');
            $table->string('nomor_ticket', 20)->unique('uq_tickets_nomor');
            $table->string('judul', 150);
            $table->text('deskripsi');
            $table->enum('status', ['open', 'in_progress', 'delayed', 'resolved', 'completed', 'cancelled'])
                ->default('open');
            $table->enum('prioritas', ['rendah', 'sedang', 'tinggi', 'kritis'])->default('sedang');
            $table->unsignedInteger('id_karyawan');
            $table->unsignedInteger('id_teknisi')->nullable();
            $table->unsignedSmallInteger('id_kategori');
            // Perangkat bersifat opsional (masalah bisa tidak terkait satu perangkat).
            $table->unsignedInteger('id_perangkat')->nullable();
            $table->string('lokasi_gangguan', 150)->nullable();
            $table->dateTime('tanggal_dibuat')->useCurrent();
            $table->dateTime('tanggal_selesai')->nullable();

            $table->index('status', 'idx_tickets_status');
            $table->index('prioritas', 'idx_tickets_prioritas');
            $table->index('id_karyawan', 'idx_tickets_karyawan');
            $table->index('id_teknisi', 'idx_tickets_teknisi');
            $table->index('id_kategori', 'idx_tickets_kategori');

            $table->foreign('id_karyawan', 'fk_tickets_karyawan')->references('id_user')->on('karyawan');
            $table->foreign('id_teknisi', 'fk_tickets_teknisi')->references('id_user')->on('teknisi');
            $table->foreign('id_kategori', 'fk_tickets_kategori')->references('id_kategori')->on('kategori_masalah');
            // Jika perangkat diisi, harus milik karyawan pelapor.
            // Jika id_perangkat NULL, MySQL tidak memeriksa foreign key gabungan ini.
            $table->foreign(['id_perangkat', 'id_karyawan'], 'fk_tickets_perangkat')
                ->references(['id_perangkat', 'id_karyawan'])->on('perangkat');
        });

        DB::statement(
            'ALTER TABLE tickets ADD CONSTRAINT ck_tickets_selesai
             CHECK (tanggal_selesai IS NULL OR tanggal_selesai >= tanggal_dibuat)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
