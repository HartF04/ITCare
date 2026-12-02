<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Alasan delay berpindah dari kolom ENUM menjadi tabel master (alasan_delay)
 * agar dapat dikelola superadmin. Data delay yang sudah ada ikut dikonversi.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alasan_delay', function (Blueprint $table) {
            $table->smallIncrements('id_alasan');
            $table->string('kode', 40)->unique('uq_alasan_kode');
            $table->string('nama_alasan', 100)->unique('uq_alasan_nama');
            $table->boolean('aktif')->default(true);
        });

        $bawaan = [
            ['tugas_atasan', 'Tugas prioritas dari atasan'],
            ['menunggu_vendor', 'Menunggu sparepart atau vendor'],
            ['menunggu_karyawan', 'Menunggu konfirmasi atau ketersediaan karyawan'],
            ['butuh_akses_izin', 'Membutuhkan akses atau izin'],
            ['eskalasi', 'Perlu eskalasi ke tim lain'],
            ['lainnya', 'Lainnya'],
        ];

        DB::table('alasan_delay')->insert(array_map(
            fn (array $b) => ['kode' => $b[0], 'nama_alasan' => $b[1], 'aktif' => 1],
            $bawaan
        ));

        Schema::table('delay_ticket', function (Blueprint $table) {
            $table->unsignedSmallInteger('id_alasan')->nullable()->after('id_teknisi');
        });

        DB::statement('UPDATE delay_ticket d JOIN alasan_delay a ON a.kode = d.kategori_alasan SET d.id_alasan = a.id_alasan');

        // View lama masih memakai kolom kategori_alasan; dibuat ulang setelah kolom diganti.
        DB::statement('DROP VIEW IF EXISTS v_ticket_delay_aktif');

        Schema::table('delay_ticket', function (Blueprint $table) {
            $table->dropColumn('kategori_alasan');
        });

        DB::statement('ALTER TABLE delay_ticket MODIFY id_alasan SMALLINT UNSIGNED NOT NULL');

        Schema::table('delay_ticket', function (Blueprint $table) {
            $table->index('id_alasan', 'idx_delay_alasan');
            $table->foreign('id_alasan', 'fk_delay_alasan')->references('id_alasan')->on('alasan_delay');
        });

        DB::statement(
            "CREATE VIEW v_ticket_delay_aktif AS
             SELECT t.id_ticket, t.nomor_ticket, t.judul, a.nama_alasan AS kategori_alasan, d.catatan_alasan,
                    d.estimasi_dilanjutkan, d.waktu_mulai_delay,
                    (d.estimasi_dilanjutkan < NOW()) AS overdue
             FROM delay_ticket d
             JOIN tickets t ON t.id_ticket = d.id_ticket
             JOIN alasan_delay a ON a.id_alasan = d.id_alasan
             WHERE d.waktu_selesai_delay IS NULL AND t.status = 'delayed'"
        );
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS v_ticket_delay_aktif');

        Schema::table('delay_ticket', function (Blueprint $table) {
            $table->dropForeign('fk_delay_alasan');
            $table->dropIndex('idx_delay_alasan');
        });

        DB::statement(
            "ALTER TABLE delay_ticket ADD COLUMN kategori_alasan
             ENUM('tugas_atasan','menunggu_vendor','menunggu_karyawan','butuh_akses_izin','eskalasi','lainnya')
             NOT NULL DEFAULT 'lainnya' AFTER id_teknisi"
        );
        DB::statement(
            "UPDATE delay_ticket d JOIN alasan_delay a ON a.id_alasan = d.id_alasan
             SET d.kategori_alasan = IF(a.kode IN ('tugas_atasan','menunggu_vendor','menunggu_karyawan','butuh_akses_izin','eskalasi'), a.kode, 'lainnya')"
        );

        Schema::table('delay_ticket', function (Blueprint $table) {
            $table->dropColumn('id_alasan');
        });

        Schema::dropIfExists('alasan_delay');

        DB::statement(
            "CREATE VIEW v_ticket_delay_aktif AS
             SELECT t.id_ticket, t.nomor_ticket, t.judul, d.kategori_alasan, d.catatan_alasan,
                    d.estimasi_dilanjutkan, d.waktu_mulai_delay,
                    (d.estimasi_dilanjutkan < NOW()) AS overdue
             FROM delay_ticket d
             JOIN tickets t ON t.id_ticket = d.id_ticket
             WHERE d.waktu_selesai_delay IS NULL AND t.status = 'delayed'"
        );
    }
};
