<?php

namespace App\Enums;

enum KategoriAlasanDelay: string
{
    case TugasAtasan = 'tugas_atasan';
    case MenungguVendor = 'menunggu_vendor';
    case MenungguKaryawan = 'menunggu_karyawan';
    case ButuhAksesIzin = 'butuh_akses_izin';
    case Eskalasi = 'eskalasi';
    case Lainnya = 'lainnya';

    public function label(): string
    {
        return match ($this) {
            self::TugasAtasan => 'Tugas prioritas dari atasan',
            self::MenungguVendor => 'Menunggu sparepart atau vendor',
            self::MenungguKaryawan => 'Menunggu konfirmasi atau ketersediaan karyawan',
            self::ButuhAksesIzin => 'Membutuhkan akses atau izin',
            self::Eskalasi => 'Perlu eskalasi ke tim lain',
            self::Lainnya => 'Lainnya',
        };
    }
}
