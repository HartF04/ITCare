<?php

namespace App\Http\Controllers\Karyawan;

use App\Enums\StatusTicket;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, DashboardService $dasbor): View
    {
        $user = $request->user();
        $scope = fn () => Ticket::query()->where('id_karyawan', $user->id_user);

        $kartu = $dasbor->kartu([
            ['label' => 'Total Ticket', 'ikon' => 'ticket', 'kelas' => 'bg-blue-100 text-blue-600', 'warna' => '#3b82f6',
                'kolom' => 'tanggal_dibuat', 'filter' => fn ($q) => $q],
            ['label' => 'Menunggu Teknisi', 'ikon' => 'wrench', 'kelas' => 'bg-violet-100 text-violet-600', 'warna' => '#8b5cf6',
                'kolom' => 'tanggal_dibuat', 'filter' => fn ($q) => $q->where('status', StatusTicket::Open->value)],
            ['label' => 'Tertunda', 'ikon' => 'alert', 'kelas' => 'bg-orange-100 text-orange-500', 'warna' => '#f97316',
                'kolom' => 'tanggal_dibuat', 'filter' => fn ($q) => $q->where('status', StatusTicket::Delayed->value)],
            ['label' => 'Selesai', 'ikon' => 'check', 'kelas' => 'bg-emerald-100 text-emerald-600', 'warna' => '#10b981',
                'kolom' => 'tanggal_selesai', 'filter' => fn ($q) => $q->where('status', StatusTicket::Completed->value)],
        ], $scope);

        $tickets = $scope()
            ->with(['kategori', 'teknisi.user', 'delayAktif'])
            ->latest('tanggal_dibuat')
            ->limit(10)
            ->get();

        return view('karyawan.dashboard', [
            'mode' => 'karyawan',
            'salam' => $user->nama,
            'subjudul' => 'Kelola ticket dan pantau status kendala IT Anda dengan mudah.',
            'bisaBuat' => true,
            'kartu' => $kartu,
            'grafik' => $dasbor->grafik($scope),
            'donat' => $dasbor->donat($scope),
            'tickets' => $tickets,
            'judulTabel' => 'Daftar Ticket',
            'semuaUrl' => route('karyawan.tickets.index'),
            'q' => (string) $request->query('q', ''),
        ]);
    }
}
