<?php

namespace App\Enums;

enum RoleUser: string
{
    case Karyawan = 'karyawan';
    case Teknisi = 'teknisi';
    case Superadmin = 'superadmin';

    public function label(): string
    {
        return match ($this) {
            self::Karyawan => 'Karyawan',
            self::Teknisi => 'Teknisi IT',
            self::Superadmin => 'Super Admin',
        };
    }
}
