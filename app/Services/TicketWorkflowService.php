<?php

namespace App\Services;

use App\Enums\StatusTicket;
use App\Exceptions\AlurTicketException;
use App\Models\AlasanDelay;
use App\Models\DelayTicket;
use App\Models\Notifikasi;
use App\Models\Penanganan;
use App\Models\RiwayatTicket;
use App\Models\Ticket;
use App\Models\User;
use App\Support\Durasi;
use App\Support\Tanggal;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Alur penanganan ticket (US3, US4, UC1 beserta alternative flow A2, A4, A6).
 *
 * Setiap tindakan: (1) mengunci baris ticket, (2) memeriksa ulang status dan hak pelaku,
 * (3) mengubah data, (4) mencatat riwayat, dan (5) mengirim notifikasi, semuanya dalam satu transaksi.
 */
class TicketWorkflowService
{
    /**
     * Teknisi mengambil ticket Open: Open -> In Progress.
     * Wajib menyebut estimasi lama pengerjaan, dan satu teknisi hanya boleh memegang
     * sejumlah batas ticket aktif (In Progress + Delayed) pada satu waktu.
     */
    public function ambil(Ticket $ticket, User $teknisi, int $durasiMenit): Ticket
    {
        return DB::transaction(function () use ($ticket, $teknisi, $durasiMenit) {
            // Kunci baris teknisi agar dua permintaan "ambil" bersamaan tidak melewati batas.
            User::whereKey($teknisi->id_user)->lockForUpdate()->first();

            $t = $this->kunci($ticket);
            $this->pastikanTeknisi($teknisi);

            if ($t->status !== StatusTicket::Open || $t->id_teknisi !== null) {
                throw new AlurTicketException('Ticket sudah diambil teknisi lain atau tidak lagi berstatus Open.');
            }

            if ($durasiMenit < 5 || $durasiMenit > 43200) {
                throw new AlurTicketException('Estimasi pengerjaan minimal 5 menit dan maksimal 30 hari.');
            }

            $beban = app(BebanTeknisiService::class);
            $aktif = $beban->aktif((int) $teknisi->id_user);

            if ($aktif >= $beban->batas()) {
                throw new AlurTicketException(
                    "Anda sudah memegang {$aktif} ticket aktif (batas {$beban->batas()}). Selesaikan salah satu ticket aktif terlebih dahulu sebelum mengambil ticket baru."
                );
            }

            $label = Durasi::label($durasiMenit);

            $this->ubahStatus($t, StatusTicket::InProgress, $teknisi, "Ticket diambil teknisi. Estimasi pengerjaan {$label}", [
                'id_teknisi' => $teknisi->id_user,
                'diambil_pada' => now(),
                'estimasi_durasi_menit' => $durasiMenit,
            ]);

            $this->notifikasi($t->id_karyawan, $t, "Ticket {$t->nomor_ticket} sedang ditangani oleh {$teknisi->nama}. Estimasi pengerjaan {$label}.");

            return $t;
        });
    }

    /** Teknisi mencatat diagnosis dan tindakan perbaikan (K6). Status tidak berubah. */
    public function catatPenanganan(Ticket $ticket, User $teknisi, string $diagnosis, ?string $tindakan): Penanganan
    {
        return DB::transaction(function () use ($ticket, $teknisi, $diagnosis, $tindakan) {
            $t = $this->kunci($ticket);
            $this->pastikanTeknisi($teknisi);
            $this->pastikanDitangani($t, $teknisi);

            if ($t->status !== StatusTicket::InProgress) {
                throw new AlurTicketException('Catatan penanganan hanya dapat ditambahkan saat ticket berstatus In Progress.');
            }

            return Penanganan::create([
                'id_ticket' => $t->id_ticket,
                'id_teknisi' => $teknisi->id_user,
                'diagnosis' => $diagnosis,
                'tindakan_perbaikan' => ($tindakan !== null && trim($tindakan) !== '') ? $tindakan : null,
                'waktu_catat' => now(),
            ]);
        });
    }

    /**
     * Teknisi menunda ticket karena tugas atasan atau alasan lain (A4): Open/In Progress -> Delayed.
     * Alasan, catatan, dan estimasi wajib.
     */
    public function tunda(Ticket $ticket, User $teknisi, AlasanDelay $alasan, string $catatan, CarbonInterface $estimasi): Ticket
    {
        return DB::transaction(function () use ($ticket, $teknisi, $alasan, $catatan, $estimasi) {
            $t = $this->kunci($ticket);
            $this->pastikanTeknisi($teknisi);

            if ($t->status !== StatusTicket::InProgress) {
                throw new AlurTicketException('Hanya ticket berstatus In Progress yang dapat ditunda. Ambil ticket terlebih dahulu.');
            }

            if ($t->id_teknisi !== null && (int) $t->id_teknisi !== (int) $teknisi->id_user) {
                throw new AlurTicketException('Ticket ini sedang ditangani teknisi lain.');
            }

            if ($t->delays()->whereNull('waktu_selesai_delay')->exists()) {
                throw new AlurTicketException('Ticket ini sudah memiliki delay yang masih berjalan.');
            }

            if ($estimasi->isPast()) {
                throw new AlurTicketException('Estimasi dilanjutkan harus setelah waktu sekarang.');
            }

            DelayTicket::create([
                'id_ticket' => $t->id_ticket,
                'id_teknisi' => $teknisi->id_user,
                'id_alasan' => $alasan->id_alasan,
                'catatan_alasan' => $catatan,
                'estimasi_dilanjutkan' => $estimasi,
                'waktu_mulai_delay' => now(),
            ]);

            $this->ubahStatus($t, StatusTicket::Delayed, $teknisi, "Ditunda: {$alasan->nama_alasan}. {$catatan}", ['id_teknisi' => $teknisi->id_user]);
            $this->notifikasi(
                $t->id_karyawan,
                $t,
                "Ticket {$t->nomor_ticket} ditunda: {$alasan->nama_alasan}. Estimasi dilanjutkan " . Tanggal::pendek($estimasi) . '.'
            );

            return $t;
        });
    }

    /** Teknisi melanjutkan ticket yang ditunda: Delayed -> In Progress. Durasi delay tercatat. */
    public function lanjutkan(Ticket $ticket, User $teknisi): Ticket
    {
        return DB::transaction(function () use ($ticket, $teknisi) {
            $t = $this->kunci($ticket);
            $this->pastikanTeknisi($teknisi);
            $this->pastikanDitangani($t, $teknisi);

            if ($t->status !== StatusTicket::Delayed) {
                throw new AlurTicketException('Hanya ticket berstatus Delayed yang dapat dilanjutkan.');
            }

            $this->tutupDelayAktif($t);
            $this->ubahStatus($t, StatusTicket::InProgress, $teknisi, 'Pengerjaan dilanjutkan');
            $this->notifikasi($t->id_karyawan, $t, "Penanganan ticket {$t->nomor_ticket} dilanjutkan oleh {$teknisi->nama}.");

            return $t;
        });
    }

    /** Teknisi menyatakan masalah selesai: In Progress -> Resolved. Wajib ada tindakan perbaikan tercatat. */
    public function selesaikan(Ticket $ticket, User $teknisi, ?string $catatan): Ticket
    {
        return DB::transaction(function () use ($ticket, $teknisi, $catatan) {
            $t = $this->kunci($ticket);
            $this->pastikanTeknisi($teknisi);
            $this->pastikanDitangani($t, $teknisi);

            if ($t->status !== StatusTicket::InProgress) {
                throw new AlurTicketException('Hanya ticket berstatus In Progress yang dapat diselesaikan.');
            }

            $adaTindakan = $t->penanganan()
                ->whereNotNull('tindakan_perbaikan')
                ->where('tindakan_perbaikan', '!=', '')
                ->exists();

            if (! $adaTindakan) {
                throw new AlurTicketException('Catat diagnosis dan tindakan perbaikan terlebih dahulu sebelum menyelesaikan ticket.');
            }

            $this->ubahStatus($t, StatusTicket::Resolved, $teknisi, $this->catatanOpsional($catatan, 'Masalah selesai diperbaiki'));
            $this->notifikasi($t->id_karyawan, $t, "Ticket {$t->nomor_ticket} telah diselesaikan. Mohon periksa dan konfirmasi hasilnya.");

            return $t;
        });
    }

    /** Teknisi membatalkan ticket: Open/Delayed -> Cancelled. Alasan wajib. */
    public function batalkan(Ticket $ticket, User $teknisi, string $alasan): Ticket
    {
        return DB::transaction(function () use ($ticket, $teknisi, $alasan) {
            $t = $this->kunci($ticket);
            $this->pastikanTeknisi($teknisi);

            if (! $t->status->canChangeTo(StatusTicket::Cancelled)) {
                throw new AlurTicketException('Ticket dengan status ini tidak dapat dibatalkan.');
            }

            if ($t->id_teknisi !== null && (int) $t->id_teknisi !== (int) $teknisi->id_user) {
                throw new AlurTicketException('Ticket ini sedang ditangani teknisi lain.');
            }

            $this->tutupDelayAktif($t);
            $this->ubahStatus($t, StatusTicket::Cancelled, $teknisi, "Dibatalkan: {$alasan}");
            $this->notifikasi($t->id_karyawan, $t, "Ticket {$t->nomor_ticket} dibatalkan teknisi. Alasan: {$alasan}");

            return $t;
        });
    }

    /** Pelapor mengonfirmasi hasil: Resolved -> Completed (A3). */
    public function konfirmasi(Ticket $ticket, User $pelapor): Ticket
    {
        return DB::transaction(function () use ($ticket, $pelapor) {
            $t = $this->kunci($ticket);
            $this->pastikanPemilik($t, $pelapor);

            if ($t->status !== StatusTicket::Resolved) {
                throw new AlurTicketException('Hanya ticket berstatus Resolved yang dapat dikonfirmasi.');
            }

            $this->ubahStatus($t, StatusTicket::Completed, $pelapor, 'Hasil perbaikan dikonfirmasi pelapor', ['tanggal_selesai' => now()]);

            if ($t->id_teknisi !== null) {
                $this->notifikasi($t->id_teknisi, $t, "Pelapor mengonfirmasi hasil perbaikan ticket {$t->nomor_ticket}.");
            }

            return $t;
        });
    }

    /** Pelapor menolak hasil: Resolved -> In Progress (A6). Alasan wajib. */
    public function tolak(Ticket $ticket, User $pelapor, string $alasan): Ticket
    {
        return DB::transaction(function () use ($ticket, $pelapor, $alasan) {
            $t = $this->kunci($ticket);
            $this->pastikanPemilik($t, $pelapor);

            if ($t->status !== StatusTicket::Resolved) {
                throw new AlurTicketException('Hanya ticket berstatus Resolved yang dapat ditolak hasilnya.');
            }

            $this->ubahStatus($t, StatusTicket::InProgress, $pelapor, "Hasil ditolak pelapor: {$alasan}");

            if ($t->id_teknisi !== null) {
                $this->notifikasi($t->id_teknisi, $t, "Pelapor menolak hasil perbaikan ticket {$t->nomor_ticket}. Alasan: {$alasan}");
            }

            return $t;
        });
    }

    // ------------------------------------------------------------------ pembantu

    private function kunci(Ticket $ticket): Ticket
    {
        return Ticket::whereKey($ticket->getKey())->lockForUpdate()->firstOrFail();
    }

    /**
     * Mengubah status sesuai aturan perpindahan (StatusTicket::nextStatuses) dan mencatat riwayat.
     *
     * @param  array<string, mixed>  $ubahan  kolom tickets lain yang ikut diubah
     */
    private function ubahStatus(Ticket $t, StatusTicket $ke, User $pelaku, string $catatan, array $ubahan = []): void
    {
        $lama = $t->status;

        if (! $lama->canChangeTo($ke)) {
            throw new AlurTicketException("Status {$lama->label()} tidak dapat langsung diubah ke {$ke->label()}.");
        }

        $t->update(['status' => $ke] + $ubahan);

        RiwayatTicket::create([
            'id_ticket' => $t->id_ticket,
            'id_user' => $pelaku->id_user,
            'status_lama' => $lama,
            'status_baru' => $ke,
            'catatan' => Str::limit($catatan, 255, ''),
            'waktu_perubahan' => now(),
        ]);
    }

    private function notifikasi(int $idUser, Ticket $t, string $pesan): void
    {
        Notifikasi::create([
            'id_user' => $idUser,
            'id_ticket' => $t->id_ticket,
            'pesan' => Str::limit($pesan, 255, ''),
            'waktu_kirim' => now(),
        ]);
    }

    private function tutupDelayAktif(Ticket $t): void
    {
        $delay = $t->delays()->whereNull('waktu_selesai_delay')->orderByDesc('id_delay')->first();

        if ($delay) {
            $delay->update(['waktu_selesai_delay' => now()]);
        }
    }

    private function catatanOpsional(?string $catatan, string $bawaan): string
    {
        return ($catatan !== null && trim($catatan) !== '') ? $catatan : $bawaan;
    }

    private function pastikanTeknisi(User $user): void
    {
        if (! $user->isTeknisi()) {
            throw new AlurTicketException('Hanya teknisi yang dapat melakukan tindakan ini.');
        }
    }

    private function pastikanDitangani(Ticket $t, User $teknisi): void
    {
        if ($t->id_teknisi === null || (int) $t->id_teknisi !== (int) $teknisi->id_user) {
            throw new AlurTicketException('Ticket ini tidak sedang Anda tangani.');
        }
    }

    private function pastikanPemilik(Ticket $t, User $pelapor): void
    {
        if ((int) $t->id_karyawan !== (int) $pelapor->id_user) {
            throw new AlurTicketException('Ticket ini bukan milik Anda.');
        }
    }
}
