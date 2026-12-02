<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotifikasiController extends Controller
{
    public function index(Request $request): View
    {
        $notifikasi = $request->user()->notifikasi()
            ->orderByDesc('waktu_kirim')
            ->orderByDesc('id_notifikasi')
            ->limit(50)
            ->get();

        return view('notifikasi.index', compact('notifikasi'));
    }

    /** Menandai satu notifikasi dibaca lalu membuka ticket terkait. */
    public function buka(Request $request, Notifikasi $notifikasi): RedirectResponse
    {
        abort_unless((int) $notifikasi->id_user === (int) $request->user()->id_user, 403);

        if (! $notifikasi->sudah_dibaca) {
            $notifikasi->update(['sudah_dibaca' => true]);
        }

        return $notifikasi->id_ticket
            ? redirect()->route('tickets.show', $notifikasi->id_ticket)
            : redirect()->route('notifikasi.index');
    }

    public function bacaSemua(Request $request): RedirectResponse
    {
        $request->user()->notifikasi()->where('sudah_dibaca', false)->update(['sudah_dibaca' => true]);

        return redirect()->route('notifikasi.index');
    }
}
