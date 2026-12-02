<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AlasanDelay;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AlasanDelayController extends Controller
{
    public function index(): View
    {
        return view('admin.alasan.index', [
            'alasan' => AlasanDelay::withCount('delays')->orderByDesc('aktif')->orderBy('nama_alasan')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_alasan' => ['required', 'string', 'max:100', Rule::unique('alasan_delay', 'nama_alasan')],
        ], $this->pesan());

        AlasanDelay::create([
            'kode' => $this->kodeUnik($data['nama_alasan']),
            'nama_alasan' => $data['nama_alasan'],
            'aktif' => true,
        ]);

        return redirect()->route('admin.alasan.index')->with('status', "Alasan delay \"{$data['nama_alasan']}\" berhasil ditambahkan.");
    }

    public function update(Request $request, AlasanDelay $alasan): RedirectResponse
    {
        $data = $request->validate([
            'nama_alasan' => ['required', 'string', 'max:100', Rule::unique('alasan_delay', 'nama_alasan')->ignore($alasan->id_alasan, 'id_alasan')],
        ], $this->pesan());

        $alasan->update($data);

        return redirect()->route('admin.alasan.index')->with('status', 'Alasan delay berhasil diperbarui.');
    }

    /** Alasan nonaktif tidak muncul di pilihan teknisi, tetapi data lama tetap utuh. */
    public function toggle(AlasanDelay $alasan): RedirectResponse
    {
        $alasan->update(['aktif' => ! $alasan->aktif]);

        return back()->with('status', $alasan->aktif
            ? "Alasan \"{$alasan->nama_alasan}\" diaktifkan."
            : "Alasan \"{$alasan->nama_alasan}\" dinonaktifkan.");
    }

    public function destroy(AlasanDelay $alasan): RedirectResponse
    {
        if ($alasan->delays()->exists()) {
            return back()->with('error', "Alasan \"{$alasan->nama_alasan}\" sudah dipakai pada delay ticket. Nonaktifkan saja agar tidak muncul lagi.");
        }

        $nama = $alasan->nama_alasan;
        $alasan->delete();

        return redirect()->route('admin.alasan.index')->with('status', "Alasan delay \"{$nama}\" berhasil dihapus.");
    }

    private function kodeUnik(string $nama): string
    {
        $dasar = Str::limit(Str::slug($nama, '_'), 30, '') ?: 'alasan';
        $kode = $dasar;
        $n = 2;

        while (AlasanDelay::where('kode', $kode)->exists()) {
            $kode = $dasar . '_' . $n++;
        }

        return $kode;
    }

    /** @return array<string, string> */
    private function pesan(): array
    {
        return [
            'nama_alasan.required' => 'Nama alasan wajib diisi.',
            'nama_alasan.max' => 'Nama alasan maksimal 100 karakter.',
            'nama_alasan.unique' => 'Alasan delay tersebut sudah ada.',
        ];
    }
}
