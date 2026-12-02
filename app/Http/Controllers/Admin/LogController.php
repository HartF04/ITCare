<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Services\LogAktivitasService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LogController extends Controller
{
    public function index(Request $request): View
    {
        $this->validasi($request);

        return view('admin.log.index', [
            'log' => $this->query($request)->paginate(30)->withQueryString(),
            'daftarAksi' => LogAktivitas::select('aksi')->distinct()->orderBy('aksi')->pluck('aksi'),
            'daftarObjek' => LogAktivitas::whereNotNull('objek')->select('objek')->distinct()->orderBy('objek')->pluck('objek'),
            'f' => $request->only(['q', 'aksi', 'objek', 'dari', 'sampai']),
        ]);
    }

    /** Ekspor CSV (maksimal 5000 baris terbaru sesuai filter). */
    public function ekspor(Request $request, LogAktivitasService $catat): StreamedResponse
    {
        $this->validasi($request);

        $baris = $this->query($request)->limit(5000)->get();
        $catat->catat('ekspor', 'Mengekspor log aktivitas ke CSV (' . $baris->count() . ' baris)');

        $nama = 'log-aktivitas-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($baris) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // agar terbaca benar di Excel
            fputcsv($out, ['Waktu', 'Pengguna', 'Peran', 'Aksi', 'Objek', 'Label', 'Deskripsi', 'Perubahan', 'IP'], ',', '"', '');

            foreach ($baris as $b) {
                fputcsv($out, [
                    $b->waktu->format('Y-m-d H:i:s'),
                    $b->nama_user,
                    $b->peran,
                    $b->aksi,
                    $b->objek,
                    $b->objek_label,
                    $b->deskripsi,
                    $b->perubahan ? json_encode($b->perubahan, JSON_UNESCAPED_UNICODE) : '',
                    $b->ip,
                ], ',', '"', '');
            }

            fclose($out);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function validasi(Request $request): void
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
        ], [
            'dari.date' => 'Format tanggal awal tidak valid.',
            'sampai.date' => 'Format tanggal akhir tidak valid.',
        ]);
    }

    private function query(Request $request): Builder
    {
        $q = trim((string) $request->query('q', ''));

        return LogAktivitas::query()
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x
                ->where('deskripsi', 'like', "%{$q}%")
                ->orWhere('nama_user', 'like', "%{$q}%")
                ->orWhere('objek_label', 'like', "%{$q}%")))
            ->when($request->filled('aksi'), fn ($w) => $w->where('aksi', $request->query('aksi')))
            ->when($request->filled('objek'), fn ($w) => $w->where('objek', $request->query('objek')))
            ->when($request->filled('dari'), fn ($w) => $w->where('waktu', '>=', Carbon::parse($request->query('dari'))->startOfDay()))
            ->when($request->filled('sampai'), fn ($w) => $w->where('waktu', '<=', Carbon::parse($request->query('sampai'))->endOfDay()))
            ->orderByDesc('waktu')
            ->orderByDesc('id_log');
    }
}
