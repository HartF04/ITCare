<?php

namespace App\Http\Controllers;

use App\Models\LampiranTicket;
use App\Models\Ticket;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TicketController extends Controller
{
    /** Detail ticket: informasi, lampiran, penanganan, riwayat status, dan riwayat delay. */
    public function show(Ticket $ticket): View
    {
        Gate::authorize('view', $ticket);

        $ticket->load([
            'karyawan.user',
            'kategori',
            'perangkat',
            'teknisi.user',
            'delayAktif.alasan',
            'lampiran' => fn ($q) => $q->orderBy('id_lampiran'),
            'komentar' => fn ($q) => $q->with('penulis')->orderBy('waktu_komentar')->orderBy('id_komentar'),
            'penanganan' => fn ($q) => $q->with('teknisi.user')->orderBy('waktu_catat')->orderBy('id_penanganan'),
            'riwayat' => fn ($q) => $q->with('pengubah')->orderBy('waktu_perubahan')->orderBy('id_riwayat'),
            'delays' => fn ($q) => $q->with(['teknisi.user', 'alasan'])->orderBy('id_delay'),
        ]);

        return view('tickets.show', compact('ticket'));
    }

    /** Mengunduh lampiran; file disimpan di disk privat, bukan folder publik. */
    public function lampiran(Ticket $ticket, LampiranTicket $lampiran): StreamedResponse
    {
        Gate::authorize('view', $ticket);

        abort_unless((int) $lampiran->id_ticket === (int) $ticket->id_ticket, 404);
        abort_unless(Storage::disk('local')->exists($lampiran->path_file), 404);

        return Storage::disk('local')->download($lampiran->path_file, $lampiran->nama_file);
    }
}
