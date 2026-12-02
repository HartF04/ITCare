<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\LogAktivitasService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request, LogAktivitasService $log): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Akun nonaktif tidak dapat masuk.
        if (! Auth::attempt($credentials + ['is_aktif' => true])) {
            $log->catat('login_gagal', "Percobaan masuk gagal untuk email {$credentials['email']}", namaCadangan: 'Tamu');

            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $log->catat('login', 'Masuk ke sistem');

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request, LogAktivitasService $log): RedirectResponse
    {
        $log->catat('logout', 'Keluar dari sistem');

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda telah keluar.');
    }
}
