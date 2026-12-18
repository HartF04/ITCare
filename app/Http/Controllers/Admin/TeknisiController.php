<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RoleUser;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\User;
use App\Services\BebanTeknisiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeknisiController extends Controller
{
    /** Total ticket yang diambil tiap teknisi beserta rinciannya per status. */
    public function index(BebanTeknisiService $beban): View
    {
        $teknisi = $beban->ringkasan();

        return view('admin.teknisi.index', [
            'teknisi' => $teknisi,
            'batas' => $beban->batas(),
            'totalDiambil' => $teknisi->sum('total'),
            'totalAktif' => $teknisi->sum('aktif'),
        ]);
    }

    /** Semua ticket yang pernah diambil satu teknisi. */
    public function show(Request $request, User $teknisi): View
    {
        abort_unless($teknisi->role === RoleUser::Teknisi, 404);

        $tickets = Ticket::with(['kategori', 'karyawan.user', 'delayAktif'])
            ->where('id_teknisi', $teknisi->id_user)
            ->latest('tanggal_dibuat')
            ->limit(300)
            ->get();

        return view('tiket.daftar', [
            'mode' => 'teknisi',
            'judul' => 'Ticket ' . $teknisi->nama,
            'subjudul' => 'Seluruh ticket yang diambil teknisi ini.',
            'bisaBuat' => false,
            'tickets' => $tickets,
            'judulTabel' => 'Daftar Ticket',
            'semuaUrl' => null,
            'q' => (string) $request->query('q', ''),
        ]);
    }
}
