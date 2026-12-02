<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusTicket;
use App\Http\Controllers\Controller;
use App\Models\DelayTicket;
use App\Models\LogAktivitas;
use App\Models\Perangkat;
use App\Models\Ticket;
use App\Models\User;
use App\Services\DashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(DashboardService $dasbor): View
    {
        $scope = fn () => Ticket::query();

        $perPeran = User::selectRaw('role, COUNT(*) AS jumlah')->groupBy('role')->pluck('jumlah', 'role');
        $penggunaAktif = User::where('is_aktif', true)->count();
        $berjalan = Ticket::whereIn('status', [
            StatusTicket::Open->value, StatusTicket::InProgress->value,
            StatusTicket::Delayed->value, StatusTicket::Resolved->value,
        ])->count();

        $lewatEstimasi = DelayTicket::whereNull('waktu_selesai_delay')
            ->where('estimasi_dilanjutkan', '<', now())
            ->whereHas('ticket', fn ($q) => $q->where('status', StatusTicket::Delayed->value))
            ->count();

        $kartu = [
            ['label' => 'Total Pengguna', 'nilai' => (int) $perPeran->sum(), 'catatan' => "{$penggunaAktif} aktif", 'ikon' => 'users', 'kelas' => 'bg-blue-100 text-blue-600'],
            ['label' => 'Total Perangkat', 'nilai' => Perangkat::count(), 'catatan' => null, 'ikon' => 'laptop', 'kelas' => 'bg-violet-100 text-violet-600'],
            ['label' => 'Total Ticket', 'nilai' => Ticket::count(), 'catatan' => "{$berjalan} masih berjalan", 'ikon' => 'ticket', 'kelas' => 'bg-emerald-100 text-emerald-600'],
            ['label' => 'Delay Lewat Estimasi', 'nilai' => $lewatEstimasi, 'catatan' => null, 'ikon' => 'alert', 'kelas' => 'bg-orange-100 text-orange-500'],
        ];

        return view('admin.dashboard', [
            'kartu' => $kartu,
            'perPeran' => $perPeran,
            'grafik' => $dasbor->grafik($scope),
            'donat' => $dasbor->donat($scope),
            'log' => LogAktivitas::orderByDesc('waktu')->orderByDesc('id_log')->limit(8)->get(),
        ]);
    }
}
