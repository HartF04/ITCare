<?php

namespace App\Services;

use App\Enums\RoleUser;
use App\Enums\StatusTicket;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Beban kerja teknisi. "Ticket aktif" = In Progress + Delayed (belum diselesaikan teknisi).
 * Ticket Resolved (menunggu konfirmasi pelapor) tidak lagi dihitung aktif.
 */
class BebanTeknisiService
{
    public function batas(): int
    {
        return max(1, (int) config('itcare.batas_ticket_aktif', 5));
    }

    public function aktif(int $idTeknisi): int
    {
        return Ticket::where('id_teknisi', $idTeknisi)
            ->whereIn('status', [StatusTicket::InProgress->value, StatusTicket::Delayed->value])
            ->count();
    }

    /** @return array{aktif: int, batas: int, penuh: bool, sisa: int, persen: int} */
    public function untuk(int $idTeknisi): array
    {
        $aktif = $this->aktif($idTeknisi);
        $batas = $this->batas();

        return [
            'aktif' => $aktif,
            'batas' => $batas,
            'penuh' => $aktif >= $batas,
            'sisa' => max(0, $batas - $aktif),
            'persen' => (int) min(100, round($aktif / $batas * 100)),
        ];
    }

    /**
     * Ringkasan semua teknisi: ticket aktif dan total ticket yang pernah diambil, per status.
     *
     * @return Collection<int, object>
     */
    public function ringkasan(bool $hanyaAktif = false): Collection
    {
        $perStatus = Ticket::query()
            ->whereNotNull('id_teknisi')
            ->selectRaw('id_teknisi, status, COUNT(*) AS jumlah')
            ->groupBy('id_teknisi', 'status')
            ->toBase()
            ->get()
            ->groupBy('id_teknisi');

        $batas = $this->batas();

        return User::where('role', RoleUser::Teknisi->value)
            ->when($hanyaAktif, fn ($q) => $q->where('is_aktif', true))
            ->with('teknisi')
            ->orderBy('nama')
            ->get()
            ->map(function (User $u) use ($perStatus, $batas) {
                $baris = ($perStatus[$u->id_user] ?? collect())->pluck('jumlah', 'status');
                $n = fn (StatusTicket $s): int => (int) ($baris[$s->value] ?? 0);
                $aktif = $n(StatusTicket::InProgress) + $n(StatusTicket::Delayed);

                return (object) [
                    'user' => $u,
                    'spesialisasi' => $u->teknisi?->spesialisasi,
                    'aktif' => $aktif,
                    'batas' => $batas,
                    'penuh' => $aktif >= $batas,
                    'persen' => (int) min(100, round($aktif / $batas * 100)),
                    'in_progress' => $n(StatusTicket::InProgress),
                    'delayed' => $n(StatusTicket::Delayed),
                    'resolved' => $n(StatusTicket::Resolved),
                    'completed' => $n(StatusTicket::Completed),
                    'cancelled' => $n(StatusTicket::Cancelled),
                    'total' => (int) $baris->sum(),
                ];
            });
    }
}
