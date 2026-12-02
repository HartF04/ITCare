<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AkunController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load(['karyawan', 'teknisi']);

        return view('akun.index', compact('user'));
    }

    public function perbaruiProfil(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validateWithBag('profil', [
            'nama' => ['required', 'string', 'max:100'],
            'email' => [
                'required', 'email', 'max:100',
                Rule::unique('users', 'email')->ignore($user->id_user, 'id_user'),
            ],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.max' => 'Nama maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah dipakai akun lain.',
        ]);

        $user->update($data);

        return redirect()->to(route('akun.index') . '#profil')->with('status', 'Profil berhasil diperbarui.');
    }

    public function perbaruiPassword(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('password', [
            'password_lama' => ['required', 'string', 'current_password'],
            'password_baru' => ['required', 'string', Password::min(8)->letters()->numbers(), 'confirmed', 'different:password_lama'],
        ], [
            'password_lama.required' => 'Password saat ini wajib diisi.',
            'password_lama.current_password' => 'Password saat ini tidak sesuai.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
            'password_baru.letters' => 'Password baru harus mengandung huruf.',
            'password_baru.numbers' => 'Password baru harus mengandung angka.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak sama.',
            'password_baru.different' => 'Password baru harus berbeda dari password saat ini.',
        ]);

        // Kolom password_hash otomatis di-hash oleh cast 'hashed' pada model User.
        $request->user()->update(['password_hash' => $data['password_baru']]);

        $request->session()->regenerate();

        return redirect()->to(route('akun.index') . '#password')->with('status', 'Password berhasil diubah.');
    }
}
