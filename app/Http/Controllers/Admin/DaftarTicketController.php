<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DaftarTicketController extends Controller
{
    /** Semua ticket di sistem (hanya dilihat; penanganan tetap oleh teknisi). */
    public function __invoke(Request $request): View
    {
        $tickets = Ticket::with(['kategori', 'karyawan.user', 'delayAktif'])
            ->latest('tanggal_dibuat')
            ->limit(300)
            ->get();

        return view('tiket.daftar', [
            'mode' => 'teknisi',
            'judul' => 'Semua Ticket',
            'subjudul' => 'Seluruh ticket di sistem. Penanganan dilakukan oleh teknisi.',
            'bisaBuat' => false,
            'tickets' => $tickets,
            'judulTabel' => 'Daftar Ticket',
            'semuaUrl' => null,
            'q' => (string) $request->query('q', ''),
        ]);
    }
}
