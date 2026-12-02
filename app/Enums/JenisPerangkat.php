<?php

namespace App\Enums;

enum JenisPerangkat: string
{
    case Laptop = 'laptop';
    case PcDesktop = 'pc_desktop';
    case Printer = 'printer';
    case Monitor = 'monitor';
    case PerangkatJaringan = 'perangkat_jaringan';
    case Lainnya = 'lainnya';

    public function label(): string
    {
        return match ($this) {
            self::Laptop => 'Laptop',
            self::PcDesktop => 'PC Desktop',
            self::Printer => 'Printer',
            self::Monitor => 'Monitor',
            self::PerangkatJaringan => 'Perangkat jaringan',
            self::Lainnya => 'Lainnya',
        };
    }
}
