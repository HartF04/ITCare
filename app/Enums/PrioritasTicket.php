<?php

namespace App\Enums;

enum PrioritasTicket: string
{
    case Rendah = 'rendah';
    case Sedang = 'sedang';
    case Tinggi = 'tinggi';
    case Kritis = 'kritis';

    public function label(): string
    {
        return match ($this) {
            self::Rendah => 'Rendah',
            self::Sedang => 'Sedang',
            self::Tinggi => 'Tinggi',
            self::Kritis => 'Kritis',
        };
    }

    public function deskripsi(): string
    {
        return match ($this) {
            self::Rendah => 'Tidak mengganggu pekerjaan',
            self::Sedang => 'Mengganggu sebagian pekerjaan',
            self::Tinggi => 'Pekerjaan terhambat',
            self::Kritis => 'Pekerjaan berhenti total',
        };
    }
}
