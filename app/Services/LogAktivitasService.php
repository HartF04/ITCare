<?php

namespace App\Services;

use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Throwable;

class LogAktivitasService
{
    /**
     * Mencatat satu aktivitas. Kegagalan mencatat log tidak boleh menggagalkan proses utama.
     *
     * @param  array<string, array{lama: mixed, baru: mixed}>|null  $perubahan
     */
    public function catat(
        string $aksi,
        string $deskripsi,
        ?string $objek = null,
        ?int $objekId = null,
        ?string $objekLabel = null,
        ?array $perubahan = null,
        ?User $pelaku = null,
        ?string $namaCadangan = null,
    ): void {
        try {
            $pelaku ??= Auth::user();

            LogAktivitas::create([
                'id_user' => $pelaku?->id_user,
                'nama_user' => $pelaku?->nama ?? $namaCadangan ?? 'Sistem',
                'peran' => $pelaku?->role?->value,
                'aksi' => $aksi,
                'objek' => $objek,
                'objek_id' => $objekId,
                'objek_label' => $objekLabel ? Str::limit($objekLabel, 150, '') : null,
                'deskripsi' => Str::limit($deskripsi, 500, ''),
                'perubahan' => $perubahan,
                'ip' => request()->ip(),
                'waktu' => now(),
            ]);
        } catch (Throwable $e) {
            report($e);
        }
    }
}
