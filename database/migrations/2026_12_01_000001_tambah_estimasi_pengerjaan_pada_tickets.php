<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dateTime('diambil_pada')->nullable()->after('id_teknisi');
            $table->unsignedInteger('estimasi_durasi_menit')->nullable()->after('diambil_pada');

            // Mempercepat penghitungan ticket aktif per teknisi.
            $table->index(['id_teknisi', 'status'], 'idx_tickets_teknisi_status');
        });

        // Ticket yang sudah diambil sebelumnya: isi waktu ambil dari riwayat (estimasi durasi tetap kosong).
        DB::statement(
            "UPDATE tickets t
             SET t.diambil_pada = (
                 SELECT MIN(r.waktu_perubahan) FROM riwayat_ticket r
                 WHERE r.id_ticket = t.id_ticket AND r.status_baru = 'in_progress'
             )
             WHERE t.id_teknisi IS NOT NULL"
        );
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropIndex('idx_tickets_teknisi_status');
            $table->dropColumn(['diambil_pada', 'estimasi_durasi_menit']);
        });
    }
};
