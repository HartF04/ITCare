@extends('layouts.app')

@section('title', 'Pengguna')

@section('content')
    @php
        $badgePeran = [
            'karyawan' => 'bg-sky-50 text-sky-700 ring-sky-600/20',
            'teknisi' => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20',
            'superadmin' => 'bg-violet-50 text-violet-700 ring-violet-600/20',
        ];
        $saya = (int) auth()->user()->id_user;
        $input = 'rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20';
    @endphp

    <x-flash />

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">Pengguna</h1>
            <p class="mt-1 text-slate-500">Kelola akun karyawan, teknisi, dan super admin.</p>
        </div>
        <a href="{{ route('admin.pengguna.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 hover:bg-indigo-700">
            <x-icon name="plus" class="h-5 w-5" /> Tambah Pengguna
        </a>
    </div>

    <form method="GET" action="{{ route('admin.pengguna.index') }}" class="mt-6 flex flex-wrap items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau email..." class="{{ $input }} min-w-[220px] flex-1">
        <select name="role" class="{{ $input }}">
            <option value="">Semua peran</option>
            @foreach (\App\Enums\RoleUser::cases() as $r)
                <option value="{{ $r->value }}" @selected($role === $r)>{{ $r->label() }}</option>
            @endforeach
        </select>
        <select name="status" class="{{ $input }}">
            <option value="">Semua status</option>
            <option value="aktif" @selected($status === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
        </select>
        <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Terapkan</button>
        @if ($q !== '' || $role || $status !== '')
            <a href="{{ route('admin.pengguna.index') }}" class="text-sm text-slate-500 hover:underline">Reset</a>
        @endif
    </form>

    <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-50 text-xs font-medium text-slate-600">
                        <th class="px-4 py-3">Pengguna</th>
                        <th class="px-4 py-3">Peran</th>
                        <th class="px-4 py-3">Informasi</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengguna as $u)
                        <tr class="border-t border-slate-100 align-middle">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#0b2a6b] text-sm font-semibold text-white">
                                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($u->nama, 0, 1)) }}
                                    </span>
                                    <div>
                                        <div class="font-medium text-slate-900">{{ $u->nama }} @if ((int) $u->id_user === $saya)<span class="text-xs font-normal text-slate-500">(Anda)</span>@endif</div>
                                        <div class="text-xs text-slate-500">{{ $u->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $badgePeran[$u->role->value] }}">{{ $u->role->label() }}</span>
                            </td>
                            <td class="px-4 py-3 text-slate-600">
                                @if ($u->karyawan)
                                    NIP {{ $u->karyawan->nip }} &middot; {{ $u->karyawan->departemen }}
                                @elseif ($u->teknisi)
                                    {{ $u->teknisi->spesialisasi ?? '-' }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium {{ $u->is_aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $u->is_aktif ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                    {{ $u->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.pengguna.edit', $u) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                        <x-icon name="pencil" class="h-4 w-4" /> Edit
                                    </a>
                                    @if ((int) $u->id_user !== $saya)
                                        <form method="POST" action="{{ route('admin.pengguna.aktif', $u) }}">
                                            @csrf
                                            <button type="submit" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                                {{ $u->is_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.pengguna.destroy', $u) }}"
                                              onsubmit="return confirm('Hapus akun {{ $u->nama }}? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50">
                                                <x-icon name="trash" class="h-4 w-4" /> Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">Tidak ada pengguna yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-halaman :paginator="$pengguna" />
    </div>
@endsection
