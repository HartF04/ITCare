<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RoleUser;
use App\Http\Controllers\Controller;
use App\Models\DelayTicket;
use App\Models\Karyawan;
use App\Models\KomentarTicket;
use App\Models\LampiranTicket;
use App\Models\Penanganan;
use App\Models\Perangkat;
use App\Models\RiwayatTicket;
use App\Models\Teknisi;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $role = RoleUser::tryFrom((string) $request->query('role'));
        $status = (string) $request->query('status', '');

        $pengguna = User::with(['karyawan', 'teknisi'])
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('nama', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")))
            ->when($role, fn ($w) => $w->where('role', $role->value))
            ->when($status === 'aktif', fn ($w) => $w->where('is_aktif', true))
            ->when($status === 'nonaktif', fn ($w) => $w->where('is_aktif', false))
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pengguna.index', compact('pengguna', 'q', 'role', 'status'));
    }

    public function create(): View
    {
        return view('admin.pengguna.create', ['peran' => RoleUser::cases()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')],
            'role' => ['required', Rule::enum(RoleUser::class)],
            'password' => ['required', 'string', Password::min(8)->letters()->numbers(), 'confirmed'],
            'nip' => ['required_if:role,karyawan', 'nullable', 'string', 'max:30', Rule::unique('karyawan', 'nip')],
            'departemen' => ['required_if:role,karyawan', 'nullable', 'string', 'max:100'],
            'spesialisasi' => ['nullable', 'string', 'max:100'],
        ], $this->pesan());

        DB::transaction(function () use ($data) {
            $user = User::create([
                'nama' => $data['nama'],
                'email' => $data['email'],
                'password_hash' => $data['password'],
                'role' => $data['role'],
                'is_aktif' => true,
            ]);

            if ($data['role'] === RoleUser::Karyawan->value) {
                Karyawan::create(['id_user' => $user->id_user, 'nip' => $data['nip'], 'departemen' => $data['departemen']]);
            }

            if ($data['role'] === RoleUser::Teknisi->value) {
                Teknisi::create(['id_user' => $user->id_user, 'spesialisasi' => $data['spesialisasi'] ?? null]);
            }
        });

        return redirect()->route('admin.pengguna.index')->with('status', "Akun {$data['nama']} berhasil dibuat.");
    }

    public function edit(User $pengguna): View
    {
        $pengguna->load(['karyawan', 'teknisi']);

        return view('admin.pengguna.edit', compact('pengguna'));
    }

    public function update(Request $request, User $pengguna): RedirectResponse
    {
        $rules = [
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($pengguna->id_user, 'id_user')],
            'password' => ['nullable', 'string', Password::min(8)->letters()->numbers(), 'confirmed'],
        ];

        if ($pengguna->role === RoleUser::Karyawan) {
            $rules['nip'] = ['required', 'string', 'max:30', Rule::unique('karyawan', 'nip')->ignore($pengguna->id_user, 'id_user')];
            $rules['departemen'] = ['required', 'string', 'max:100'];
        }

        if ($pengguna->role === RoleUser::Teknisi) {
            $rules['spesialisasi'] = ['nullable', 'string', 'max:100'];
        }

        $data = $request->validate($rules, $this->pesan());
        $aktif = $request->boolean('is_aktif');

        if (! $aktif && $pengguna->is_aktif) {
            if ($galat = $this->tolakNonaktif($request, $pengguna)) {
                return back()->withErrors(['is_aktif' => $galat])->withInput();
            }
        }

        DB::transaction(function () use ($pengguna, $data, $aktif) {
            $pengguna->fill(['nama' => $data['nama'], 'email' => $data['email'], 'is_aktif' => $aktif]);

            if (! empty($data['password'])) {
                $pengguna->password_hash = $data['password'];
            }

            $pengguna->save();

            $pengguna->karyawan?->update(['nip' => $data['nip'] ?? $pengguna->karyawan->nip, 'departemen' => $data['departemen'] ?? $pengguna->karyawan->departemen]);
            $pengguna->teknisi?->update(['spesialisasi' => $data['spesialisasi'] ?? null]);
        });

        return redirect()->route('admin.pengguna.index')->with('status', "Akun {$pengguna->nama} berhasil diperbarui.");
    }

    public function toggleAktif(Request $request, User $pengguna): RedirectResponse
    {
        if ($pengguna->is_aktif && ($galat = $this->tolakNonaktif($request, $pengguna))) {
            return back()->with('error', $galat);
        }

        $pengguna->update(['is_aktif' => ! $pengguna->is_aktif]);

        return back()->with('status', $pengguna->is_aktif
            ? "Akun {$pengguna->nama} diaktifkan."
            : "Akun {$pengguna->nama} dinonaktifkan.");
    }

    public function destroy(Request $request, User $pengguna): RedirectResponse
    {
        if ((int) $pengguna->id_user === (int) $request->user()->id_user) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        if ($pengguna->isSuperadmin() && ! $this->adaSuperadminAktifLain($pengguna)) {
            return back()->with('error', 'Tidak dapat menghapus superadmin terakhir.');
        }

        if ($this->punyaRiwayat($pengguna)) {
            return back()->with('error', 'Akun ini sudah memiliki riwayat (ticket, perangkat, komentar, atau catatan lain) sehingga tidak dapat dihapus. Nonaktifkan akun ini sebagai gantinya.');
        }

        $nama = $pengguna->nama;

        DB::transaction(function () use ($pengguna) {
            Karyawan::whereKey($pengguna->id_user)->delete();
            Teknisi::whereKey($pengguna->id_user)->delete();
            $pengguna->delete(); // notifikasi ikut terhapus (CASCADE), log mempertahankan nama_user
        });

        return redirect()->route('admin.pengguna.index')->with('status', "Akun {$nama} berhasil dihapus.");
    }

    /** Pesan galat bila akun tidak boleh dinonaktifkan; null bila boleh. */
    private function tolakNonaktif(Request $request, User $pengguna): ?string
    {
        if ((int) $pengguna->id_user === (int) $request->user()->id_user) {
            return 'Anda tidak dapat menonaktifkan akun sendiri.';
        }

        if ($pengguna->isSuperadmin() && ! $this->adaSuperadminAktifLain($pengguna)) {
            return 'Tidak dapat menonaktifkan superadmin aktif terakhir.';
        }

        return null;
    }

    private function adaSuperadminAktifLain(User $kecuali): bool
    {
        return User::where('role', RoleUser::Superadmin->value)
            ->where('is_aktif', true)
            ->where('id_user', '!=', $kecuali->id_user)
            ->exists();
    }

    /** Akun yang sudah muncul di data ticket dan lain-lain tidak boleh dihapus (kunci asing). */
    private function punyaRiwayat(User $u): bool
    {
        $id = $u->id_user;

        return Ticket::where('id_karyawan', $id)->orWhere('id_teknisi', $id)->exists()
            || Perangkat::where('id_karyawan', $id)->exists()
            || Penanganan::where('id_teknisi', $id)->exists()
            || DelayTicket::where('id_teknisi', $id)->exists()
            || RiwayatTicket::where('id_user', $id)->exists()
            || KomentarTicket::where('id_user', $id)->exists()
            || LampiranTicket::where('id_user', $id)->exists();
    }

    /** @return array<string, string> */
    private function pesan(): array
    {
        return [
            'nama.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah dipakai akun lain.',
            'role.required' => 'Peran wajib dipilih.',
            'role.enum' => 'Peran yang dipilih tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.letters' => 'Password harus mengandung huruf.',
            'password.numbers' => 'Password harus mengandung angka.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'nip.required_if' => 'NIP wajib diisi untuk karyawan.',
            'nip.required' => 'NIP wajib diisi.',
            'nip.unique' => 'NIP sudah terdaftar.',
            'departemen.required_if' => 'Departemen wajib diisi untuk karyawan.',
            'departemen.required' => 'Departemen wajib diisi.',
        ];
    }
}
