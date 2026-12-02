<?php

namespace App\Http\Controllers\Admin;

use App\Enums\JenisPerangkat;
use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use App\Models\Perangkat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PerangkatController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $jenis = JenisPerangkat::tryFrom((string) $request->query('jenis'));

        $perangkat = Perangkat::with('karyawan.user')
            ->withCount('tickets')
            ->when($q !== '', fn ($w) => $w->where(function ($x) use ($q) {
                $x->where('nama_perangkat', 'like', "%{$q}%")
                    ->orWhere('kode_aset', 'like', "%{$q}%")
                    ->orWhere('nomor_seri', 'like', "%{$q}%")
                    ->orWhere('merek', 'like', "%{$q}%")
                    ->orWhere('model', 'like', "%{$q}%")
                    ->orWhereHas('karyawan.user', fn ($u) => $u->where('nama', 'like', "%{$q}%"));
            }))
            ->when($jenis, fn ($w) => $w->where('jenis', $jenis->value))
            ->orderBy('nama_perangkat')
            ->paginate(15)
            ->withQueryString();

        return view('admin.perangkat.index', ['perangkat' => $perangkat, 'q' => $q, 'jenisDipilih' => $jenis, 'jenis' => JenisPerangkat::cases()]);
    }

    public function create(): View
    {
        return view('admin.perangkat.create', $this->dataForm());
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->aturan(null), $this->pesan());

        $perangkat = Perangkat::create($data);

        return redirect()->route('admin.perangkat.index')->with('status', "Perangkat {$perangkat->nama_perangkat} berhasil ditambahkan.");
    }

    public function edit(Perangkat $perangkat): View
    {
        $perangkat->loadCount('tickets');

        return view('admin.perangkat.edit', $this->dataForm() + ['perangkat' => $perangkat]);
    }

    public function update(Request $request, Perangkat $perangkat): RedirectResponse
    {
        $data = $request->validate($this->aturan($perangkat), $this->pesan());

        // Pasangan (perangkat, pemilik) dirujuk oleh ticket, jadi pemilik dikunci bila sudah dipakai.
        if ((int) $data['id_karyawan'] !== (int) $perangkat->id_karyawan && $perangkat->tickets()->exists()) {
            return back()->withErrors(['id_karyawan' => 'Pemilik tidak dapat diubah karena perangkat sudah dipakai pada ticket.'])->withInput();
        }

        $perangkat->update($data);

        return redirect()->route('admin.perangkat.index')->with('status', "Perangkat {$perangkat->nama_perangkat} berhasil diperbarui.");
    }

    public function destroy(Perangkat $perangkat): RedirectResponse
    {
        if ($perangkat->tickets()->exists()) {
            return back()->with('error', 'Perangkat ini sudah dipakai pada ticket sehingga tidak dapat dihapus.');
        }

        $nama = $perangkat->nama_perangkat;
        $perangkat->delete();

        return redirect()->route('admin.perangkat.index')->with('status', "Perangkat {$nama} berhasil dihapus.");
    }

    /** @return array<string, mixed> */
    private function dataForm(): array
    {
        return [
            'pemilik' => Karyawan::with('user')->get()->sortBy(fn ($k) => $k->user->nama)->values(),
            'jenis' => JenisPerangkat::cases(),
        ];
    }

    /** @return array<string, mixed> */
    private function aturan(?Perangkat $perangkat): array
    {
        $id = $perangkat?->id_perangkat;

        return [
            'id_karyawan' => ['required', 'integer', Rule::exists('karyawan', 'id_user')],
            'nama_perangkat' => ['required', 'string', 'max:100'],
            'jenis' => ['required', Rule::enum(JenisPerangkat::class)],
            'kode_aset' => ['nullable', 'string', 'max:50', Rule::unique('perangkat', 'kode_aset')->ignore($id, 'id_perangkat')],
            'merek' => ['nullable', 'string', 'max:50'],
            'model' => ['nullable', 'string', 'max:50'],
            'nomor_seri' => ['nullable', 'string', 'max:100', Rule::unique('perangkat', 'nomor_seri')->ignore($id, 'id_perangkat')],
            'lokasi' => ['nullable', 'string', 'max:100'],
        ];
    }

    /** @return array<string, string> */
    private function pesan(): array
    {
        return [
            'id_karyawan.required' => 'Pemilik perangkat wajib dipilih.',
            'id_karyawan.exists' => 'Pemilik yang dipilih tidak valid.',
            'nama_perangkat.required' => 'Nama perangkat wajib diisi.',
            'jenis.required' => 'Jenis perangkat wajib dipilih.',
            'jenis.enum' => 'Jenis perangkat yang dipilih tidak valid.',
            'kode_aset.unique' => 'Kode aset sudah terdaftar.',
            'nomor_seri.unique' => 'Nomor seri sudah terdaftar.',
        ];
    }
}
