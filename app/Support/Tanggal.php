<?php

namespace App\Support;

use Carbon\CarbonInterface;

class Tanggal
{
    private const BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    /** Contoh: 23 Okt 2026, 03:04 */
    public static function pendek(CarbonInterface $waktu): string
    {
        return $waktu->format('j') . ' ' . self::BULAN[$waktu->month - 1] . ' ' . $waktu->format('Y, H:i');
    }

    /** Contoh: 23 Okt */
    public static function hariBulan(CarbonInterface $waktu): string
    {
        return $waktu->format('j') . ' ' . self::BULAN[$waktu->month - 1];
    }
}
