<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Services\BebanTeknisiService;
use Illuminate\View\View;

class TeknisiController extends Controller
{
    /** Karyawan melihat beban kerja teknisi: ticket aktif dan total ticket yang sudah diambil. */
    public function __invoke(BebanTeknisiService $beban): View
    {
        return view('karyawan.teknisi.index', [
            'teknisi' => $beban->ringkasan(hanyaAktif: true),
            'batas' => $beban->batas(),
        ]);
    }
}
