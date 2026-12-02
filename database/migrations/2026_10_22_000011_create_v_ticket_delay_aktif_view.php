<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(
            "CREATE OR REPLACE VIEW v_ticket_delay_aktif AS
             SELECT t.id_ticket, t.nomor_ticket, t.judul, d.kategori_alasan, d.catatan_alasan,
                    d.estimasi_dilanjutkan, d.waktu_mulai_delay,
                    (d.estimasi_dilanjutkan < NOW()) AS overdue
             FROM delay_ticket d
             JOIN tickets t ON t.id_ticket = d.id_ticket
             WHERE d.waktu_selesai_delay IS NULL AND t.status = 'delayed'"
        );
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS v_ticket_delay_aktif');
    }
};
