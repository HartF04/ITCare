<?php

namespace App\Http\Controllers\Teknisi;

use App\Enums\StatusTicket;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Services\BebanTeknisiService;
use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, DashboardService $dasbor, BebanTeknisiService $beban): View
    {
        $user = $request->user();
        $saya = $user->id_user;
        $semua = fn () => Ticket::query();

        $kartu = $dasbor->kartu([
            ['label' => 'Belum Diambil', 'ikon' => 'inbox', 'kelas' => 'bg-blue-100 text-blue-600', 'warna' => '#3b82f6',
                'kolom' => 'tanggal_dibuat',
                'filter' => fn ($q) => $q->where('status', StatusTicket::Open->value)->whereNull('id_teknisi')],
            ['label' => 'Saya Tangani', 'ikon' => 'wrench', 'kelas' => 'bg-violet-100 text-violet-600', 'warna' => '#8b5cf6',
                'kolom' => 'tanggal_dibuat',
                'filter' => fn ($q) => $q->where('id_teknisi', $saya)->where('status', StatusTicket::InProgress->value)],
            ['label' => 'Tertunda', 'ikon' => 'alert', 'kelas' => 'bg-orange-100 text-orange-500', 'warna' => '#f97316',
                'kolom' => 'tanggal_dibuat',
                'filter' => fn ($q) => $q->where('id_teknisi', $saya)->where('status', StatusTicket::Delayed->value)],
            ['label' => 'Menunggu Konfirmasi', 'ikon' => 'check', 'kelas' => 'bg-emerald-100 text-emerald-600', 'warna' => '#10b981',
                'kolom' => 'tanggal_dibuat',
                'filter' => fn ($q) => $q->where('id_teknisi', $saya)->where('status', StatusTicket::Resolved->value)],
        ], $semua);

        $tickets = $semua()
            ->with(['kategori', 'karyawan.user', 'delayAktif'])
            ->latest('tanggal_dibuat')
            ->limit(10)
            ->get();

        return view('teknisi.dashboard', [
            'mode' => 'teknisi',
            'salam' => $user->nama,
            'subjudul' => 'Kelola ticket yang masuk dan pantau penanganan gangguan IT dengan mudah.',
            'bisaBuat' => false,
            'beban' => $beban->untuk((int) $user->id_user),
            'kartu' => $kartu,
            'grafik' => $dasbor->grafik($semua),
            'donat' => $dasbor->donat($semua),
            'tickets' => $tickets,
            'judulTabel' => 'Daftar Ticket',
            'semuaUrl' => route('teknisi.tickets.masuk'),
            'q' => (string) $request->query('q', ''),
        ]);
    }
}
