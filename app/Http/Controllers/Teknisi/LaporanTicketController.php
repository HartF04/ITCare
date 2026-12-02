<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Services\LaporanTicketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class LaporanTicketController extends Controller
{
    /**
     * Mengunduh berita acara PDF.
     * Tambahkan ?format=html untuk melihat tampilannya di browser (pratinjau).
     */
    public function __invoke(Request $request, Ticket $ticket, LaporanTicketService $laporan): Response
    {
        Gate::authorize('unduhLaporan', $ticket);

        $pengguna = $request->user();

        if ($request->query('format') === 'html') {
            return response($laporan->html($ticket, $pengguna));
        }

        try {
            $isi = $laporan->pdf($ticket, $pengguna);
        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('tickets.show', $ticket)
                ->with('error', 'Gagal membuat PDF: ' . $e->getMessage());
        }

        $nama = 'Berita-Acara-' . $ticket->nomor_ticket . '.pdf';

        return response($isi, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $nama . '"',
        ]);
    }
}
