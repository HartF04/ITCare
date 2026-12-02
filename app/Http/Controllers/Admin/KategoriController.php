<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriMasalah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KategoriController extends Controller
{
    public function index(): View
    {
        return view('admin.kategori.index', [
            'kategori' => KategoriMasalah::withCount('tickets')->orderBy('nama_kategori')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:50', Rule::unique('kategori_masalah', 'nama_kategori')],
        ], $this->pesan());

        KategoriMasalah::create($data);

        return redirect()->route('admin.kategori.index')->with('status', "Kategori {$data['nama_kategori']} berhasil ditambahkan.");
    }

    public function update(Request $request, KategoriMasalah $kategori): RedirectResponse
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:50', Rule::unique('kategori_masalah', 'nama_kategori')->ignore($kategori->id_kategori, 'id_kategori')],
        ], $this->pesan());

        $kategori->update($data);

        return redirect()->route('admin.kategori.index')->with('status', 'Kategori berhasil diperbarui.');
    }

    public function destroy(KategoriMasalah $kategori): RedirectResponse
    {
        if ($kategori->tickets()->exists()) {
            return back()->with('error', "Kategori {$kategori->nama_kategori} sudah dipakai pada ticket sehingga tidak dapat dihapus.");
        }

        $nama = $kategori->nama_kategori;
        $kategori->delete();

        return redirect()->route('admin.kategori.index')->with('status', "Kategori {$nama} berhasil dihapus.");
    }

    /** @return array<string, string> */
    private function pesan(): array
    {
        return [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 50 karakter.',
            'nama_kategori.unique' => 'Nama kategori sudah ada.',
        ];
    }
}
