<?php

namespace App\Services;

use App\Enums\StatusTicket;
use App\Support\Tanggal;
use Carbon\CarbonInterface;
use Closure;
use Illuminate\Database\Eloquent\Builder;

/**
 * Data untuk dasbor: kartu ringkasan, grafik, dan donat status.
 * Semua metode menerima $scope: fungsi yang mengembalikan query Ticket baru
 * (misalnya hanya ticket milik karyawan tertentu).
 */
class DashboardService
{
    private const WARNA_STATUS = [
        'open' => '#0ea5e9',
        'in_progress' => '#3b82f6',
        'delayed' => '#f59e0b',
        'resolved' => '#10b981',
        'completed' => '#a855f7',
        'cancelled' => '#fb923c',
    ];

    /**
     * @param  array<int, array{label: string, ikon: string, kelas: string, warna: string, kolom: string, filter: Closure}>  $definisi
     * @return array<int, array<string, mixed>>
     */
    public function kartu(array $definisi, Closure $scope): array
    {
        $hasil = [];

        foreach ($definisi as $d) {
            $qNilai = $scope();
            ($d['filter'])($qNilai);

            $qSeri = $scope();
            ($d['filter'])($qSeri);
            $seri = $this->seri($qSeri, $d['kolom'], 14);

            $lama = array_sum(array_slice($seri, 0, 7));
            $baru = array_sum(array_slice($seri, 7));

            $hasil[] = [
                'label' => $d['label'],
                'ikon' => $d['ikon'],
                'kelas' => $d['kelas'],
                'warna' => $d['warna'],
                'nilai' => $qNilai->count(),
                'seri' => $seri,
                'tren' => $lama > 0 ? (int) round(($baru - $lama) / $lama * 100) : ($baru > 0 ? 100 : 0),
            ];
        }

        return $hasil;
    }

    /**
     * Grafik "Total Ticket" (dibuat per hari) dan "Selesai" (Completed per hari)
     * untuk rentang 7 Hari, 30 Hari, dan 3 Bulan (per minggu).
     *
     * @return array<string, array{labels: array<int, string>, total: array<int, int>, selesai: array<int, int>}>
     */
    public function grafik(Closure $scope): array
    {
        $hari = 91;
        $mulai = now()->startOfDay()->subDays($hari - 1);

        $dibuat = $this->perHari($scope(), 'tanggal_dibuat', $mulai);
        $selesai = $this->perHari($scope()->where('status', StatusTicket::Completed->value), 'tanggal_selesai', $mulai);

        $tanggal = [];
        $total = [];
        $beres = [];

        for ($i = 0; $i < $hari; $i++) {
            $t = $mulai->copy()->addDays($i);
            $kunci = $t->format('Y-m-d');
            $tanggal[] = $t;
            $total[] = (int) ($dibuat[$kunci] ?? 0);
            $beres[] = (int) ($selesai[$kunci] ?? 0);
        }

        $harian = function (int $n) use ($tanggal, $total, $beres, $hari): array {
            $awal = $hari - $n;

            return [
                'labels' => array_map(fn (CarbonInterface $t) => Tanggal::hariBulan($t), array_slice($tanggal, $awal)),
                'total' => array_slice($total, $awal),
                'selesai' => array_slice($beres, $awal),
            ];
        };

        $mingguan = ['labels' => [], 'total' => [], 'selesai' => []];
        for ($m = 0; $m < 13; $m++) {
            $mingguan['labels'][] = Tanggal::hariBulan($tanggal[$m * 7]);
            $mingguan['total'][] = array_sum(array_slice($total, $m * 7, 7));
            $mingguan['selesai'][] = array_sum(array_slice($beres, $m * 7, 7));
        }

        return [
            '7 Hari' => $harian(7),
            '30 Hari' => $harian(30),
            '3 Bulan' => $mingguan,
        ];
    }

    /**
     * Data donat per status (hanya status yang punya ticket).
     *
     * @return array{total: int, segmen: array<int, array{label: string, nilai: int, warna: string}>}
     */
    public function donat(Closure $scope): array
    {
        $jumlah = $scope()
            ->selectRaw('status, COUNT(*) AS total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $segmen = [];
        foreach (StatusTicket::cases() as $status) {
            $nilai = (int) ($jumlah[$status->value] ?? 0);
            if ($nilai > 0) {
                $segmen[] = ['label' => $status->label(), 'nilai' => $nilai, 'warna' => self::WARNA_STATUS[$status->value]];
            }
        }

        return ['total' => (int) $jumlah->sum(), 'segmen' => $segmen];
    }

    /** @return array<int, int> jumlah per hari selama $hari hari terakhir */
    private function seri(Builder $q, string $kolom, int $hari): array
    {
        $mulai = now()->startOfDay()->subDays($hari - 1);
        $per = $this->perHari($q, $kolom, $mulai);

        $seri = [];
        for ($i = 0; $i < $hari; $i++) {
            $seri[] = (int) ($per[$mulai->copy()->addDays($i)->format('Y-m-d')] ?? 0);
        }

        return $seri;
    }

    /** @return array<string, int> [tanggal Y-m-d => jumlah]; $kolom hanya diisi konstanta internal */
    private function perHari(Builder $q, string $kolom, CarbonInterface $mulai): array
    {
        return $q->whereBetween($kolom, [$mulai, now()->endOfDay()])
            ->selectRaw("DATE({$kolom}) AS tgl, COUNT(*) AS jumlah")
            ->groupBy('tgl')
            ->pluck('jumlah', 'tgl')
            ->all();
    }
}
