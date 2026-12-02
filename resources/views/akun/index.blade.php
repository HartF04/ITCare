@extends('layouts.app')

@section('title', 'Pengaturan Akun')

@section('content')
    @php
        $input = 'mt-1.5 block w-full rounded-xl border bg-white px-4 py-2.5 text-sm placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20';
    @endphp

    <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Pengaturan Akun</h1>
        <p class="mt-1 text-slate-500">Kelola data profil dan keamanan akun Anda.</p>

        @if (session('status'))
            <div class="mt-5 rounded-xl bg-emerald-50 px-4 py-2.5 text-sm text-emerald-800">{{ session('status') }}</div>
        @endif

        {{-- ================= PROFIL ================= --}}
        <section id="profil" class="mt-6 scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center gap-4 border-b border-slate-100 pb-5">
                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-[#0b2a6b] text-xl font-semibold text-white">
                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->nama, 0, 1)) }}
                </span>
                <div>
                    <h2 class="text-lg font-semibold">Profil Saya</h2>
                    <span class="inline-block rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-700">{{ $user->role->label() }}</span>
                </div>
            </div>

            <form method="POST" action="{{ route('akun.profil') }}" class="mt-5 space-y-5">
                @csrf
                @method('PUT')

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="nama" class="block text-sm font-semibold">Nama lengkap</label>
                        <input id="nama" name="nama" type="text" value="{{ old('nama', $user->nama) }}" maxlength="100" required
                               class="{{ $input }} {{ $errors->profil->has('nama') ? 'border-red-500' : 'border-slate-300' }}">
                        @error('nama', 'profil') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-semibold">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" maxlength="100" required autocomplete="username"
                               class="{{ $input }} {{ $errors->profil->has('email') ? 'border-red-500' : 'border-slate-300' }}">
                        @error('email', 'profil') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <dl class="grid gap-4 rounded-xl bg-slate-50 p-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-xs text-slate-500">Peran</dt>
                        <dd class="font-medium">{{ $user->role->label() }}</dd>
                    </div>
                    @if ($user->karyawan)
                        <div>
                            <dt class="text-xs text-slate-500">NIP</dt>
                            <dd class="font-medium">{{ $user->karyawan->nip }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">Departemen</dt>
                            <dd class="font-medium">{{ $user->karyawan->departemen }}</dd>
                        </div>
                    @endif
                    @if ($user->teknisi)
                        <div>
                            <dt class="text-xs text-slate-500">Spesialisasi</dt>
                            <dd class="font-medium">{{ $user->teknisi->spesialisasi ?? '-' }}</dd>
                        </div>
                    @endif
                </dl>
                <p class="text-xs text-slate-500">Peran, NIP, departemen, dan spesialisasi diatur oleh administrator.</p>

                <div class="flex justify-end">
                    <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Simpan profil</button>
                </div>
            </form>
        </section>

        {{-- ================= PASSWORD ================= --}}
        <section id="password" class="mt-6 scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold">Ubah Password</h2>
            <p class="text-sm text-slate-500">Gunakan minimal 8 karakter dengan kombinasi huruf dan angka.</p>

            <form method="POST" action="{{ route('akun.password') }}" class="mt-5 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="password_lama" class="block text-sm font-semibold">Password saat ini</label>
                    <input id="password_lama" name="password_lama" type="password" required autocomplete="current-password"
                           class="{{ $input }} {{ $errors->password->has('password_lama') ? 'border-red-500' : 'border-slate-300' }}">
                    @error('password_lama', 'password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="password_baru" class="block text-sm font-semibold">Password baru</label>
                        <input id="password_baru" name="password_baru" type="password" required autocomplete="new-password"
                               class="{{ $input }} {{ $errors->password->has('password_baru') ? 'border-red-500' : 'border-slate-300' }}">
                        @error('password_baru', 'password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password_baru_confirmation" class="block text-sm font-semibold">Konfirmasi password baru</label>
                        <input id="password_baru_confirmation" name="password_baru_confirmation" type="password" required autocomplete="new-password"
                               class="{{ $input }} border-slate-300">
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Ubah password</button>
                </div>
            </form>
        </section>
    </div>
@endsection
