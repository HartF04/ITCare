<?php

namespace App\Observers;

use App\Models\AlasanDelay;
use App\Models\KategoriMasalah;
use App\Models\Perangkat;
use App\Models\Ticket;
use App\Models\User;
use App\Services\LogAktivitasService;
use BackedEnum;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;

/**
 * Mencatat otomatis pembuatan, perubahan, dan penghapusan data penting ke log aktivitas.
 * Dipasang pada model dengan atribut #[ObservedBy([CatatLogObserver::class])].
 */
class CatatLogObserver
{
    /** Kolom yang tidak pernah dicatat nilainya. */
    private const RAHASIA = ['password_hash'];

    public function created(Model $model): void
    {
        [$jenis, $label] = $this->identitas($model);

        $this->log('buat', "Membuat {$jenis}: {$label}", $model, $jenis, $label, null);
    }

    public function updated(Model $model): void
    {
        $perubahan = $this->selisih($model);

        if ($perubahan === []) {
            return;
        }

        [$jenis, $label] = $this->identitas($model);

        if ($model instanceof Ticket && isset($perubahan['status'])) {
            $lama = $perubahan['status']['lama'];
            $baru = $perubahan['status']['baru'];
            $this->log('status', "Status ticket {$label}: {$lama} -> {$baru}", $model, $jenis, $label, $perubahan);

            return;
        }

        $this->log('ubah', "Mengubah {$jenis}: {$label}", $model, $jenis, $label, $perubahan);
    }

    public function deleted(Model $model): void
    {
        [$jenis, $label] = $this->identitas($model);

        $this->log('hapus', "Menghapus {$jenis}: {$label}", $model, $jenis, $label, null);
    }

    /** @return array{0: string, 1: string} [jenis objek, label objek] */
    private function identitas(Model $model): array
    {
        return match (true) {
            $model instanceof User => ['Pengguna', $model->nama . ' (' . ($model->role?->label() ?? '-') . ')'],
            $model instanceof Perangkat => ['Perangkat', (string) $model->nama_perangkat],
            $model instanceof KategoriMasalah => ['Kategori', (string) $model->nama_kategori],
            $model instanceof AlasanDelay => ['Alasan Delay', (string) $model->nama_alasan],
            $model instanceof Ticket => ['Ticket', (string) $model->nomor_ticket],
            default => [class_basename($model), (string) $model->getKey()],
        };
    }

    /** @return array<string, array{lama: mixed, baru: mixed}> */
    private function selisih(Model $model): array
    {
        $hasil = [];

        foreach (array_keys($model->getChanges()) as $kolom) {
            if (in_array($kolom, self::RAHASIA, true)) {
                $hasil[$kolom] = ['lama' => '[disembunyikan]', 'baru' => '[diubah]'];

                continue;
            }

            $hasil[$kolom] = [
                'lama' => $this->nilai($model->getRawOriginal($kolom)),
                'baru' => $this->nilai($model->getAttributes()[$kolom] ?? null),
            ];
        }

        return $hasil;
    }

    private function nilai(mixed $v): mixed
    {
        return match (true) {
            $v instanceof BackedEnum => $v->value,
            $v instanceof DateTimeInterface => $v->format('Y-m-d H:i:s'),
            is_scalar($v) || $v === null => $v,
            default => json_encode($v),
        };
    }

    /** @param  array<string, array{lama: mixed, baru: mixed}>|null  $perubahan */
    private function log(string $aksi, string $deskripsi, Model $model, string $jenis, string $label, ?array $perubahan): void
    {
        app(LogAktivitasService::class)->catat(
            $aksi,
            $deskripsi,
            $jenis,
            (int) $model->getKey(),
            $label,
            $perubahan,
        );
    }
}
