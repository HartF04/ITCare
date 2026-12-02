<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** Mengarahkan pengguna ke dasbor sesuai perannya (kata kunci pencarian ikut dibawa). */
    public function __invoke(Request $request): RedirectResponse
    {
        $user = $request->user();
        $rute = match (true) {
            $user->isSuperadmin() => 'admin.dashboard',
            $user->isTeknisi() => 'teknisi.dashboard',
            default => 'karyawan.dashboard',
        };

        return redirect()->route($rute, array_filter(['q' => $request->query('q')]));
    }
}
