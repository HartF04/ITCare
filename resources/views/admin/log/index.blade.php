@extends('layouts.app')

@section('title', 'Log Aktivitas')

@section('content')
    @php
        $warnaAksi = [
            'buat' => 'bg-emerald-100 text-emerald-700',
            'ubah' => 'bg-amber-100 text-amber-700',
            'hapus' => 'bg-red-100 text-red-700',
            'status' => 'bg-blue-100 text-blue-700',
            'login' => 'bg-slate-100 text-slate-600',
            'logout' => 'bg-slate-100 text-slate-600',
            'login_gagal' => 'bg-red-100 text-red-700',
            'ekspor' => 'bg-violet-100 text-violet-700',
        ];
        $input = 'rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20';
        $adaFilter = collect($f)->filter(fn ($v) => $v !== null && $v !== '')->isNotEmpty();
    @endphp

    <x-flash />

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">Log Aktivitas</h1>
            <p class="mt-1 text-slate-500">Jejak aktivitas pengguna: login, perubahan data, dan perubahan status ticket.</p>
        </div>
        <a href="{{ route('admin.log.ekspor', array_filter($f)) }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50">
            <x-icon name="download" class="h-5 w-5" /> Ekspor CSV
        </a>
    </div>

    <form method="GET" action="{{ route('admin.log.index') }}" class="mt-6 flex flex-wrap items-end gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="min-w-[220px] flex-1">
            <label class="block text-xs font-medium text-slate-500">Cari</label>
            <input type="search" name="q" value="{{ $f['q'] ?? '' }}" placeholder="Deskripsi, pengguna, atau objek..." class="{{ $input }} mt-1 w-full">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-500">Aksi</label>
            <select name="aksi" class="{{ $input }} mt-1">
                <option value="">Semua</option>
                @foreach ($daftarAksi as $a)
                    <option value="{{ $a }}" @selected(($f['aksi'] ?? '') === $a)>{{ $a }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-500">Objek</label>
            <select name="objek" class="{{ $input }} mt-1">
                <option value="">Semua</option>
                @foreach ($daftarObjek as $o)
                    <option value="{{ $o }}" @selected(($f['objek'] ?? '') === $o)>{{ $o }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-500">Dari</label>
            <input type="date" name="dari" value="{{ $f['dari'] ?? '' }}" class="{{ $input }} mt-1">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-500">Sampai</label>
            <input type="date" name="sampai" value="{{ $f['sampai'] ?? '' }}" class="{{ $input }} mt-1">
        </div>
        <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Terapkan</button>
        @if ($adaFilter)
            <a href="{{ route('admin.log.index') }}" class="pb-2 text-sm text-slate-500 hover:underline">Reset</a>
        @endif
    </form>

    <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-50 text-xs font-medium text-slate-600">
                        <th class="px-4 py-3">Waktu</th>
                        <th class="px-4 py-3">Pengguna</th>
                        <th class="px-4 py-3">Aksi</th>
                        <th class="px-4 py-3">Keterangan</th>
                        <th class="px-4 py-3">IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($log as $item)
                        <tr class="border-t border-slate-100 align-top">
                            <td class="whitespace-nowrap px-4 py-3 text-slate-600">{{ \App\Support\Tanggal::pendek($item->waktu) }}</td>
                            <td class="px-4 py-3">
                                <div class="font-medium">{{ $item->nama_user }}</div>
                                @if ($item->peran)<div class="text-xs text-slate-500">{{ $item->peran }}</div>@endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2 py-0.5 text-[11px] font-medium {{ $warnaAksi[$item->aksi] ?? 'bg-slate-100 text-slate-600' }}">{{ $item->aksi }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="break-words">{{ $item->deskripsi }}</div>
                                @if ($item->perubahan)
                                    <details class="mt-1 text-xs text-slate-600">
                                        <summary class="cursor-pointer text-indigo-600">Lihat perubahan</summary>
                                        <ul class="mt-1 space-y-0.5 rounded-lg bg-slate-50 p-2">
                                            @foreach ($item->perubahan as $kolom => $nilai)
                                                <li>
                                                    <span class="font-medium">{{ $kolom }}</span>:
                                                    <span class="text-red-600">{{ is_scalar($nilai['lama'] ?? null) || ($nilai['lama'] ?? null) === null ? ($nilai['lama'] ?? '(kosong)') : json_encode($nilai['lama']) }}</span>
                                                    &rarr;
                                                    <span class="text-emerald-700">{{ is_scalar($nilai['baru'] ?? null) || ($nilai['baru'] ?? null) === null ? ($nilai['baru'] ?? '(kosong)') : json_encode($nilai['baru']) }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </details>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-xs text-slate-500">{{ $item->ip ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">Tidak ada aktivitas yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-halaman :paginator="$log" />
    </div>
@endsection
