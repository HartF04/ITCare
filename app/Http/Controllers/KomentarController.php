<?php

namespace App\Http\Controllers;

use App\Exceptions\AlurTicketException;
use App\Models\Ticket;
use App\Services\KomentarService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class KomentarController extends Controller
{
    public function store(Request $request, Ticket $ticket, KomentarService $komentar): RedirectResponse
    {
        Gate::authorize('view', $ticket);

        $data = $request->validateWithBag('komentar', [
            'isi' => ['required', 'string', 'max:2000'],
        ], [
            'isi.required' => 'Komentar tidak boleh kosong.',
            'isi.max' => 'Komentar maksimal 2000 karakter.',
        ]);

        $tujuan = route('tickets.show', $ticket) . '#komentar';

        try {
            $komentar->tambah($ticket, $request->user(), $data['isi']);
        } catch (AlurTicketException $e) {
            return redirect()->to($tujuan)->with('error', $e->getMessage());
        }

        return redirect()->to($tujuan);
    }
}
