<?php

namespace App\Services;

use App\Enums\StatusTicket;
use App\Exceptions\AlurTicketException;
use App\Models\KomentarTicket;
use App\Models\Notifikasi;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KomentarService
{
    /**
     * Menambah komentar dan memberi tahu pihak lawan:
     * komentar teknisi -> pelapor, komentar pelapor -> teknisi yang menangani (bila sudah ada).
     */
    public function tambah(Ticket $ticket, User $penulis, string $isi): KomentarTicket
    {
        return DB::transaction(function () use ($ticket, $penulis, $isi) {
            $t = Ticket::whereKey($ticket->getKey())->lockForUpdate()->firstOrFail();

            if (in_array($t->status, [StatusTicket::Completed, StatusTicket::Cancelled], true)) {
                throw new AlurTicketException('Komentar ditutup karena ticket sudah selesai atau dibatalkan.');
            }

            $komentar = KomentarTicket::create([
                'id_ticket' => $t->id_ticket,
                'id_user' => $penulis->id_user,
                'isi' => $isi,
                'waktu_komentar' => now(),
            ]);

            $penerima = $penulis->isTeknisi() ? $t->id_karyawan : $t->id_teknisi;

            if ($penerima !== null && (int) $penerima !== (int) $penulis->id_user) {
                Notifikasi::create([
                    'id_user' => $penerima,
                    'id_ticket' => $t->id_ticket,
                    'pesan' => Str::limit("{$penulis->nama} berkomentar pada ticket {$t->nomor_ticket}: " . Str::limit($isi, 80), 255, ''),
                    'waktu_kirim' => now(),
                ]);
            }

            return $komentar;
        });
    }
}
