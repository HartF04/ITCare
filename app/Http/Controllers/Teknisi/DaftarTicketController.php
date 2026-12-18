<?php

namespace App\Http\Controllers\Teknisi;

use App\Enums\StatusTicket;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Services\BebanTeknisiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DaftarTicketController extends Controller
{
    /** "Ticket Masuk": ticket Open yang belum diambil teknisi mana pun (K4). */
    public function masuk(Request $request, BebanTeknisiService $beban): View
    {
        $tickets = Ticket::with(['kategori', 'karyawan.user', 'delayAktif'])
            ->where('status', StatusTicket::Open->value)
            ->whereNull('id_teknisi')
            ->latest('tanggal_dibuat')
            ->limit(200)
            ->get();

        return view('tiket.daftar', [
            'mode' => 'teknisi',
            'judul' => 'Ticket Masuk',
            'subjudul' => 'Ticket baru yang belum diambil teknisi.',
            'bisaBuat' => false,
            'beban' => $beban->untuk((int) $request->user()->id_user),
            'tickets' => $tickets,
            'judulTabel' => 'Ticket Belum Diambil',
            'semuaUrl' => null,
            'q' => (string) $request->query('q', ''),
        ]);
    }

    /** "Ticket Saya": ticket yang sedang atau pernah ditangani teknisi ini. */
    public function saya(Request $request, BebanTeknisiService $beban): View
    {
        $tickets = Ticket::with(['kategori', 'karyawan.user', 'delayAktif'])
            ->where('id_teknisi', $request->user()->id_user)
            ->latest('tanggal_dibuat')
            ->limit(200)
            ->get();

        return view('tiket.daftar', [
            'mode' => 'teknisi',
            'judul' => 'Ticket Saya',
            'subjudul' => 'Ticket yang Anda ambil, termasuk yang tertunda atau sudah selesai.',
            'bisaBuat' => false,
            'beban' => $beban->untuk((int) $request->user()->id_user),
            'tickets' => $tickets,
            'judulTabel' => 'Daftar Ticket',
            'semuaUrl' => null,
            'q' => (string) $request->query('q', ''),
        ]);
    }
}
