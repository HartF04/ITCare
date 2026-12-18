<?php

namespace App\Support;

class Durasi
{
    /** Mengubah angka + satuan (menit, jam, hari) menjadi menit. */
    public static function keMenit(int $angka, string $satuan): int
    {
        return match ($satuan) {
            'hari' => $angka * 1440,
            'jam' => $angka * 60,
            default => $angka,
        };
    }

    /** Contoh: 150 -> "2 jam 30 menit", 1440 -> "1 hari". */
    public static function label(int $menit): string
    {
        $bagian = [];
        $hari = intdiv($menit, 1440);
        $jam = intdiv($menit % 1440, 60);
        $sisa = $menit % 60;

        if ($hari > 0) {
            $bagian[] = "{$hari} hari";
        }
        if ($jam > 0) {
            $bagian[] = "{$jam} jam";
        }
        if ($sisa > 0 || $bagian === []) {
            $bagian[] = "{$sisa} menit";
        }

        return implode(' ', $bagian);
    }
}
