<?php

namespace App\Enums;

enum StatusTicket: string
{
    case Open = 'open';
    case InProgress = 'in_progress';
    case Delayed = 'delayed';
    case Resolved = 'resolved';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Open',
            self::InProgress => 'In Progress',
            self::Delayed => 'Delayed',
            self::Resolved => 'Resolved',
            self::Completed => 'Completed',
            self::Cancelled => 'Cancelled',
        };
    }

    /** Keterangan singkat untuk karyawan pelapor. */
    public function keteranganKaryawan(): string
    {
        return match ($this) {
            self::Open => 'Ticket sudah diterima sistem dan menunggu teknisi mengambil tugas.',
            self::InProgress => 'Teknisi sedang menangani ticket Anda.',
            self::Delayed => 'Penanganan ditunda sementara. Alasan dan estimasi dilanjutkan tertera di bawah.',
            self::Resolved => 'Teknisi menyatakan masalah sudah selesai. Mohon periksa dan konfirmasi hasilnya.',
            self::Completed => 'Ticket telah selesai ditangani.',
            self::Cancelled => 'Ticket dibatalkan.',
        };
    }

    /** Keterangan singkat untuk teknisi. */
    public function keteranganTeknisi(): string
    {
        return match ($this) {
            self::Open => 'Belum ada teknisi yang menangani. Ambil ticket untuk mulai bekerja.',
            self::InProgress => 'Ticket sedang dalam penanganan.',
            self::Delayed => 'Penanganan ditunda. Lanjutkan setelah kendala teratasi.',
            self::Resolved => 'Masalah dinyatakan selesai. Menunggu konfirmasi pelapor.',
            self::Completed => 'Ticket telah selesai ditangani.',
            self::Cancelled => 'Ticket dibatalkan.',
        };
    }

    /**
     * Perpindahan status yang diizinkan (Stage 1, bagian 3.2).
     *
     * @return array<int, self>
     */
    public function nextStatuses(): array
    {
        return match ($this) {
            self::Open => [self::InProgress, self::Delayed, self::Cancelled],
            self::InProgress => [self::Delayed, self::Resolved],
            self::Delayed => [self::InProgress, self::Cancelled],
            self::Resolved => [self::Completed, self::InProgress],
            self::Completed, self::Cancelled => [],
        };
    }

    public function canChangeTo(self $target): bool
    {
        return in_array($target, $this->nextStatuses(), true);
    }
}
