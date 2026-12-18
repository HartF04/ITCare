<?php

namespace App\Http\Controllers\Teknisi;

use App\Exceptions\AlurTicketException;
use App\Http\Controllers\Controller;
use App\Models\AlasanDelay;
use App\Models\Ticket;
use App\Services\TicketWorkflowService;
use App\Support\Durasi;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class TicketAksiController extends Controller
{
    /** Mengambil ticket: wajib mengisi estimasi lama pengerjaan; batas ticket aktif dicek di service. */
    public function ambil(Request $request, Ticket $ticket, TicketWorkflowService $alur): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'durasi' => ['required', 'integer', 'min:1', 'max:999'],
            'satuan' => ['required', Rule::in(['menit', 'jam', 'hari'])],
        ], [
            'durasi.required' => 'Estimasi lama pengerjaan wajib diisi.',
            'durasi.integer' => 'Estimasi harus berupa angka bulat.',
            'durasi.min' => 'Estimasi minimal 1.',
            'durasi.max' => 'Estimasi maksimal 999.',
            'satuan.required' => 'Satuan waktu wajib dipilih.',
            'satuan.in' => 'Satuan waktu tidak valid.',
        ]);

        $validator->after(function ($v) use ($request) {
            if ($v->errors()->isEmpty()) {
                $menit = Durasi::keMenit((int) $request->input('durasi'), (string) $request->input('satuan'));

                if ($menit < 5 || $menit > 43200) {
                    $v->errors()->add('durasi', 'Estimasi pengerjaan minimal 5 menit dan maksimal 30 hari.');
                }
            }
        });

        $data = $validator->validateWithBag('ambil');
        $menit = Durasi::keMenit((int) $data['durasi'], $data['satuan']);

        return $this->jalankan(
            $ticket,
            fn () => $alur->ambil($ticket, $request->user(), $menit),
            "Ticket {$ticket->nomor_ticket} berhasil diambil. Estimasi pengerjaan: " . Durasi::label($menit) . '. Status: In Progress.'
        );
    }

    public function penanganan(Request $request, Ticket $ticket, TicketWorkflowService $alur): RedirectResponse
    {
        $data = $request->validateWithBag('penanganan', [
            'diagnosis' => ['required', 'string', 'max:5000'],
            'tindakan_perbaikan' => ['nullable', 'string', 'max:5000'],
        ], [
            'diagnosis.required' => 'Hasil diagnosis wajib diisi.',
            'diagnosis.max' => 'Diagnosis maksimal 5000 karakter.',
            'tindakan_perbaikan.max' => 'Tindakan perbaikan maksimal 5000 karakter.',
        ]);

        return $this->jalankan(
            $ticket,
            fn () => $alur->catatPenanganan($ticket, $request->user(), $data['diagnosis'], $data['tindakan_perbaikan'] ?? null),
            'Catatan penanganan berhasil disimpan.'
        );
    }

    /** A4 dan A5: alasan, catatan, dan estimasi wajib diisi. */
    public function tunda(Request $request, Ticket $ticket, TicketWorkflowService $alur): RedirectResponse
    {
        $data = $request->validateWithBag('tunda', [
            'id_alasan' => ['required', Rule::exists('alasan_delay', 'id_alasan')->where('aktif', true)],
            'catatan_alasan' => ['required', 'string', 'max:500'],
            'estimasi_dilanjutkan' => ['required', 'date', 'after:now'],
        ], [
            'id_alasan.required' => 'Alasan delay wajib dipilih.',
            'id_alasan.exists' => 'Alasan delay yang dipilih tidak valid atau sudah dinonaktifkan.',
            'catatan_alasan.required' => 'Catatan alasan delay wajib diisi.',
            'catatan_alasan.max' => 'Catatan alasan maksimal 500 karakter.',
            'estimasi_dilanjutkan.required' => 'Estimasi dilanjutkan wajib diisi.',
            'estimasi_dilanjutkan.date' => 'Format estimasi tidak valid.',
            'estimasi_dilanjutkan.after' => 'Estimasi dilanjutkan harus setelah waktu sekarang.',
        ]);

        return $this->jalankan(
            $ticket,
            fn () => $alur->tunda(
                $ticket,
                $request->user(),
                AlasanDelay::findOrFail($data['id_alasan']),
                $data['catatan_alasan'],
                Carbon::parse($data['estimasi_dilanjutkan'])
            ),
            "Ticket {$ticket->nomor_ticket} ditunda. Pelapor telah diberi tahu."
        );
    }

    public function lanjutkan(Request $request, Ticket $ticket, TicketWorkflowService $alur): RedirectResponse
    {
        return $this->jalankan(
            $ticket,
            fn () => $alur->lanjutkan($ticket, $request->user()),
            "Penanganan ticket {$ticket->nomor_ticket} dilanjutkan. Status: In Progress."
        );
    }

    public function selesai(Request $request, Ticket $ticket, TicketWorkflowService $alur): RedirectResponse
    {
        $data = $request->validateWithBag('selesai', [
            'catatan' => ['nullable', 'string', 'max:200'],
        ], [
            'catatan.max' => 'Catatan maksimal 200 karakter.',
        ]);

        return $this->jalankan(
            $ticket,
            fn () => $alur->selesaikan($ticket, $request->user(), $data['catatan'] ?? null),
            "Ticket {$ticket->nomor_ticket} ditandai Resolved. Menunggu konfirmasi pelapor."
        );
    }

    public function batalkan(Request $request, Ticket $ticket, TicketWorkflowService $alur): RedirectResponse
    {
        $data = $request->validateWithBag('batalkan', [
            'alasan' => ['required', 'string', 'max:200'],
        ], [
            'alasan.required' => 'Alasan pembatalan wajib diisi.',
            'alasan.max' => 'Alasan maksimal 200 karakter.',
        ]);

        return $this->jalankan(
            $ticket,
            fn () => $alur->batalkan($ticket, $request->user(), $data['alasan']),
            "Ticket {$ticket->nomor_ticket} dibatalkan."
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
