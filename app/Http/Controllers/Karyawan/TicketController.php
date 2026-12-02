<?php

namespace App\Http\Controllers\Karyawan;

use App\Enums\PrioritasTicket;
use App\Enums\StatusTicket;
use App\Exceptions\TicketTidakDapatDiubahException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Karyawan\StoreTicketRequest;
use App\Http\Requests\Karyawan\UpdateTicketRequest;
use App\Models\KategoriMasalah;
use App\Models\Perangkat;
use App\Models\Ticket;
use App\Services\TicketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function create(Request $request): View
    {
        return view('karyawan.tickets.create', $this->dataForm($request));
    }

    public function store(StoreTicketRequest $request, TicketService $service): RedirectResponse
    {
        $data = collect($request->validated())->except('lampiran')->all();

        $ticket = $service->buat($request->user(), $data, $request->file('lampiran', []));

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('status', "Ticket {$ticket->nomor_ticket} berhasil dibuat dengan status Open.");
    }

    public function edit(Request $request, Ticket $ticket): View|RedirectResponse
    {
        if ($penolakan = $this->tolakJikaTidakBolehDiubah($request, $ticket)) {
            return $penolakan;
        }

        $ticket->load('lampiran');

        return view('karyawan.tickets.edit', $this->dataForm($request) + ['ticket' => $ticket]);
    }

    public function update(UpdateTicketRequest $request, Ticket $ticket, TicketService $service): RedirectResponse
    {
        if ($penolakan = $this->tolakJikaTidakBolehDiubah($request, $ticket)) {
            return $penolakan;
        }

        $data = collect($request->validated())->except(['lampiran', 'hapus_lampiran'])->all();

        try {
            $service->perbarui(
                $ticket,
                $request->user(),
                $data,
                $request->file('lampiran', []),
                $request->validated('hapus_lampiran') ?? [],
            );
        } catch (TicketTidakDapatDiubahException $e) {
            return redirect()->route('karyawan.dashboard')->with('error', $e->getMessage());
        }

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('status', "Ticket {$ticket->nomor_ticket} berhasil diperbarui.");
    }

    public function destroy(Request $request, Ticket $ticket, TicketService $service): RedirectResponse
    {
        if ($penolakan = $this->tolakJikaTidakBolehDiubah($request, $ticket)) {
            return $penolakan;
        }

        $nomor = $ticket->nomor_ticket;

        try {
            $service->hapus($ticket, $request->user());
        } catch (TicketTidakDapatDiubahException $e) {
            return redirect()->route('karyawan.dashboard')->with('error', $e->getMessage());
        }

        return redirect()
            ->route('karyawan.dashboard')
            ->with('status', "Ticket {$nomor} berhasil dihapus.");
    }

    /** @return array<string, mixed> */
    private function dataForm(Request $request): array
    {
        return [
            'kategori' => KategoriMasalah::orderBy('nama_kategori')->get(),
            'prioritas' => PrioritasTicket::cases(),
            'perangkat' => Perangkat::where('id_karyawan', $request->user()->id_user)
                ->orderBy('nama_perangkat')
                ->get(),
        ];
    }

    /** Bukan pemilik: 403. Pemilik tetapi sudah tidak Open: kembali ke dasbor dengan pesan. */
    private function tolakJikaTidakBolehDiubah(Request $request, Ticket $ticket): ?RedirectResponse
    {
        abort_unless((int) $ticket->id_karyawan === (int) $request->user()->id_user, 403);

        if ($ticket->status !== StatusTicket::Open) {
            return redirect()
                ->route('karyawan.dashboard')
                ->with('error', 'Ticket ini sudah diproses teknisi dan tidak dapat diubah atau dihapus.');
        }

        return null;
    }
}
