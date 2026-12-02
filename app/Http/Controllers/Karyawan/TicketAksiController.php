<?php

namespace App\Http\Controllers\Karyawan;

use App\Exceptions\AlurTicketException;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Services\TicketWorkflowService;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TicketAksiController extends Controller
{
    public function konfirmasi(Request $request, Ticket $ticket, TicketWorkflowService $alur): RedirectResponse
    {
        return $this->jalankan(
            $ticket,
            fn () => $alur->konfirmasi($ticket, $request->user()),
            "Terima kasih. Ticket {$ticket->nomor_ticket} selesai (Completed)."
        );
    }

    /** A6: hasil ditolak, alasan wajib. */
    public function tolak(Request $request, Ticket $ticket, TicketWorkflowService $alur): RedirectResponse
    {
        $data = $request->validateWithBag('tolak', [
            'alasan' => ['required', 'string', 'max:200'],
        ], [
            'alasan.required' => 'Alasan penolakan wajib diisi.',
            'alasan.max' => 'Alasan maksimal 200 karakter.',
        ]);

        return $this->jalankan(
            $ticket,
            fn () => $alur->tolak($ticket, $request->user(), $data['alasan']),
            "Hasil ditolak. Ticket {$ticket->nomor_ticket} kembali ke In Progress."
        );
    }

    private function jalankan(Ticket $ticket, Closure $aksi, string $pesanSukses): RedirectResponse
    {
        try {
            $aksi();
        } catch (AlurTicketException $e) {
            return redirect()->route('tickets.show', $ticket)->with('error', $e->getMessage());
        }

        return redirect()->route('tickets.show', $ticket)->with('status', $pesanSukses);
    }
}
