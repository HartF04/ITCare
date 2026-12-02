<?php

namespace App\Policies;

use App\Enums\StatusTicket;
use App\Models\Ticket;
use App\Models\User;

/**
 * Menentukan siapa yang boleh melihat ticket dan tombol tindakan apa yang tampil.
 * Pemeriksaan yang mengikat tetap dilakukan ulang di TicketService / TicketWorkflowService.
 */
class TicketPolicy
{
    /** Teknisi melihat semua ticket; karyawan hanya ticket miliknya. */
    public function view(User $user, Ticket $ticket): bool
    {
        return $user->isTeknisi() || $user->isSuperadmin() || $this->milikSendiri($user, $ticket);
    }

    /** Pelapor hanya boleh mengubah ticket miliknya selama masih Open. */
    public function update(User $user, Ticket $ticket): bool
    {
        return $this->milikSendiri($user, $ticket) && $ticket->status === StatusTicket::Open;
    }

    /** Pelapor hanya boleh menghapus ticket miliknya selama masih Open. */
    public function delete(User $user, Ticket $ticket): bool
    {
        return $this->update($user, $ticket);
    }

    /** Menulis komentar: siapa pun yang boleh melihat ticket, selama ticket belum selesai atau dibatalkan. */
    public function komentar(User $user, Ticket $ticket): bool
    {
        return ! $user->isSuperadmin()
            && $this->view($user, $ticket)
            && ! in_array($ticket->status, [StatusTicket::Completed, StatusTicket::Cancelled], true);
    }

    /** Laporan PDF (berita acara) untuk ticket yang penanganannya sudah berakhir, berhasil maupun tidak. */
    public function unduhLaporan(User $user, Ticket $ticket): bool
    {
        return ($user->isTeknisi() || $user->isSuperadmin())
            && in_array($ticket->status, [StatusTicket::Resolved, StatusTicket::Completed, StatusTicket::Cancelled], true);
    }

    public function ambil(User $user, Ticket $ticket): bool
    {
        return $user->isTeknisi() && $ticket->status === StatusTicket::Open && $ticket->id_teknisi === null;
    }

    public function catatPenanganan(User $user, Ticket $ticket): bool
    {
        return $this->ditangani($user, $ticket) && $ticket->status === StatusTicket::InProgress;
    }

    public function selesaikan(User $user, Ticket $ticket): bool
    {
        return $this->catatPenanganan($user, $ticket);
    }

    public function tunda(User $user, Ticket $ticket): bool
    {
        if (! $user->isTeknisi()) {
            return false;
        }

        return match ($ticket->status) {
            StatusTicket::Open => $ticket->id_teknisi === null || $this->ditangani($user, $ticket),
            StatusTicket::InProgress => $this->ditangani($user, $ticket),
            default => false,
        };
    }

    public function lanjutkan(User $user, Ticket $ticket): bool
    {
        return $this->ditangani($user, $ticket) && $ticket->status === StatusTicket::Delayed;
    }

    public function batalkan(User $user, Ticket $ticket): bool
    {
        return $user->isTeknisi()
            && in_array($ticket->status, [StatusTicket::Open, StatusTicket::Delayed], true)
            && ($ticket->id_teknisi === null || $this->ditangani($user, $ticket));
    }

    public function konfirmasi(User $user, Ticket $ticket): bool
    {
        return $this->milikSendiri($user, $ticket) && $ticket->status === StatusTicket::Resolved;
    }

    public function tolak(User $user, Ticket $ticket): bool
    {
        return $this->konfirmasi($user, $ticket);
    }

    private function milikSendiri(User $user, Ticket $ticket): bool
    {
        return $user->isKaryawan() && (int) $ticket->id_karyawan === (int) $user->id_user;
    }

    private function ditangani(User $user, Ticket $ticket): bool
    {
        return $user->isTeknisi()
            && $ticket->id_teknisi !== null
            && (int) $ticket->id_teknisi === (int) $user->id_user;
    }
}
