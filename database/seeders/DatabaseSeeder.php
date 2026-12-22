<?php

namespace Database\Seeders;

use App\Enums\JenisPerangkat;
use App\Enums\PrioritasTicket;
use App\Enums\RoleUser;
use App\Enums\StatusTicket;
use App\Models\AlasanDelay;
use App\Models\DelayTicket;
use App\Models\Karyawan;
use App\Models\KategoriMasalah;
use App\Models\Notifikasi;
use App\Models\Penanganan;
use App\Models\Perangkat;
use App\Models\RiwayatTicket;
use App\Models\Teknisi;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Hanya untuk development. Jangan dipakai di server produksi. */
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->error('Seeder ini berisi akun contoh berpassword lemah dan tidak boleh dijalankan di produksi.');
            $this->command?->line('Buat super admin dengan: php artisan itcare:buat-admin');

            return;
        }

        $password = 'password';
        $hari = now()->format('Ymd');

        // Akun
        $farhan = User::create(['nama' => 'Farhan', 'email' => 'farhan@itcare.test', 'password_hash' => $password, 'role' => RoleUser::Karyawan]);
        $dina = User::create(['nama' => 'Dina Pratama', 'email' => 'dina@itcare.test', 'password_hash' => $password, 'role' => RoleUser::Karyawan]);
        $budi = User::create(['nama' => 'Budi Santoso', 'email' => 'budi@itcare.test', 'password_hash' => $password, 'role' => RoleUser::Teknisi]);

        Karyawan::create(['id_user' => $farhan->id_user, 'nip' => 'K-001', 'departemen' => 'Keuangan']);
        Karyawan::create(['id_user' => $dina->id_user, 'nip' => 'K-002', 'departemen' => 'Pemasaran']);
        Teknisi::create(['id_user' => $budi->id_user, 'spesialisasi' => 'Jaringan dan perangkat keras']);

        // Master data
        foreach (['Jaringan', 'Printer', 'Komputer lambat', 'Perangkat rusak'] as $nama) {
            KategoriMasalah::create(['nama_kategori' => $nama]);
        }
        $jaringan = KategoriMasalah::where('nama_kategori', 'Jaringan')->first();
        $printer = KategoriMasalah::where('nama_kategori', 'Printer')->first();
        $lambat = KategoriMasalah::where('nama_kategori', 'Komputer lambat')->first();

        Perangkat::create(['id_karyawan' => $farhan->id_user, 'nama_perangkat' => 'Laptop Lenovo ThinkPad T14', 'jenis' => JenisPerangkat::Laptop, 'kode_aset' => 'IT-LPT-001', 'merek' => 'Lenovo', 'model' => 'ThinkPad T14', 'nomor_seri' => 'SN-LT-001', 'lokasi' => 'Lantai 2 - Ruang Finance']);
        $printerHp = Perangkat::create(['id_karyawan' => $farhan->id_user, 'nama_perangkat' => 'Printer HP LaserJet', 'jenis' => JenisPerangkat::Printer, 'kode_aset' => 'IT-PRT-002', 'merek' => 'HP', 'model' => 'LaserJet Pro M404', 'nomor_seri' => 'SN-PR-002', 'lokasi' => 'Lantai 2 - Ruang Finance']);
        $pc = Perangkat::create(['id_karyawan' => $dina->id_user, 'nama_perangkat' => 'PC Desktop Dell', 'jenis' => JenisPerangkat::PcDesktop, 'kode_aset' => 'IT-PC-003', 'merek' => 'Dell', 'model' => 'OptiPlex 7090', 'nomor_seri' => 'SN-PC-003', 'lokasi' => 'Lantai 3 - Ruang Marketing']);

        // Ticket 1: Open -> In Progress -> Delayed (tugas atasan)
        $t1 = Ticket::create([
            'nomor_ticket' => "ITC-{$hari}-001",
            'judul' => 'Printer tidak bisa mencetak',
            'deskripsi' => 'Printer berstatus offline sejak pagi.',
            'status' => StatusTicket::Delayed,
            'prioritas' => PrioritasTicket::Tinggi,
            'id_karyawan' => $farhan->id_user,
            'id_teknisi' => $budi->id_user,
            'diambil_pada' => now()->subHours(2),
            'estimasi_durasi_menit' => 240,
            'id_kategori' => $printer->id_kategori,
            'id_perangkat' => $printerHp->id_perangkat,
            'lokasi_gangguan' => 'Lantai 2 - Ruang Finance',
            'tanggal_dibuat' => now()->subHours(3),
        ]);

        RiwayatTicket::create(['id_ticket' => $t1->id_ticket, 'id_user' => $farhan->id_user, 'status_lama' => null, 'status_baru' => StatusTicket::Open, 'catatan' => 'Ticket dibuat', 'waktu_perubahan' => now()->subHours(3)]);
        RiwayatTicket::create(['id_ticket' => $t1->id_ticket, 'id_user' => $budi->id_user, 'status_lama' => StatusTicket::Open, 'status_baru' => StatusTicket::InProgress, 'catatan' => 'Ticket diambil teknisi', 'waktu_perubahan' => now()->subHours(2)]);
        RiwayatTicket::create(['id_ticket' => $t1->id_ticket, 'id_user' => $budi->id_user, 'status_lama' => StatusTicket::InProgress, 'status_baru' => StatusTicket::Delayed, 'catatan' => 'Tugas prioritas dari atasan', 'waktu_perubahan' => now()->subHour()]);

        Penanganan::create(['id_ticket' => $t1->id_ticket, 'id_teknisi' => $budi->id_user, 'diagnosis' => 'Driver printer tidak terbaca oleh sistem.', 'tindakan_perbaikan' => null, 'waktu_catat' => now()->subHours(2)]);

        DelayTicket::create([
            'id_ticket' => $t1->id_ticket,
            'id_teknisi' => $budi->id_user,
            'id_alasan' => AlasanDelay::where('kode', 'tugas_atasan')->value('id_alasan'),
            'catatan_alasan' => 'Teknisi mengerjakan instalasi jaringan kantor atas perintah atasan.',
            'estimasi_dilanjutkan' => now()->addDay(),
            'waktu_mulai_delay' => now()->subHour(),
        ]);

        Notifikasi::create(['id_user' => $farhan->id_user, 'id_ticket' => $t1->id_ticket, 'pesan' => "Ticket {$t1->nomor_ticket} ditunda: tugas prioritas dari atasan."]);

        // Ticket 2: masih Open
        $t2 = Ticket::create([
            'nomor_ticket' => "ITC-{$hari}-002",
            'judul' => 'Komputer sangat lambat',
            'deskripsi' => 'PC butuh 10 menit untuk menyala.',
            'status' => StatusTicket::Open,
            'prioritas' => PrioritasTicket::Sedang,
            'id_karyawan' => $dina->id_user,
            'id_kategori' => $lambat->id_kategori,
            'id_perangkat' => $pc->id_perangkat,
            'lokasi_gangguan' => 'Lantai 3 - Ruang Marketing',
            'tanggal_dibuat' => now()->subMinutes(30),
        ]);

        RiwayatTicket::create(['id_ticket' => $t2->id_ticket, 'id_user' => $dina->id_user, 'status_lama' => null, 'status_baru' => StatusTicket::Open, 'catatan' => 'Ticket dibuat', 'waktu_perubahan' => now()->subMinutes(30)]);

        // Ticket 3: tanpa perangkat (masalah jaringan area)
        $t3 = Ticket::create([
            'nomor_ticket' => "ITC-{$hari}-003",
            'judul' => 'Wi-Fi sering putus di area meeting',
            'deskripsi' => 'Koneksi putus-putus sejak pagi, terutama saat video call.',
            'status' => StatusTicket::Open,
            'prioritas' => PrioritasTicket::Kritis,
            'id_karyawan' => $dina->id_user,
            'id_kategori' => $jaringan->id_kategori,
            'id_perangkat' => null,
            'lokasi_gangguan' => 'Lantai 3 - Ruang Meeting',
            'tanggal_dibuat' => now()->subMinutes(10),
        ]);

        RiwayatTicket::create(['id_ticket' => $t3->id_ticket, 'id_user' => $dina->id_user, 'status_lama' => null, 'status_baru' => StatusTicket::Open, 'catatan' => 'Ticket dibuat', 'waktu_perubahan' => now()->subMinutes(10)]);

        $this->call(SuperadminSeeder::class);
    }
}
