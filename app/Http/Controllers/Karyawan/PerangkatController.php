<?php

namespace App\Http\Controllers\Karyawan;

use App\Enums\JenisPerangkat;
use App\Http\Controllers\Controller;
use App\Http\Requests\Karyawan\StorePerangkatRequest;
use App\Models\Perangkat;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PerangkatController extends Controller
{
    public function create(): View
    {
        return view('karyawan.perangkat.create', ['jenis' => JenisPerangkat::cases()]);
    }

    public function store(StorePerangkatRequest $request): RedirectResponse
    {
        Perangkat::create($request->validated() + ['id_karyawan' => $request->user()->id_user]);

        return redirect()
            ->route('karyawan.tickets.create')
            ->with('status', 'Perangkat berhasil ditambahkan.');
    }
}
