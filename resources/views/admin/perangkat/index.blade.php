@extends('layouts.app')

@section('title', 'Perangkat')

@section('content')
    @php
        $input = 'rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20';
    @endphp

    <x-flash />

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">Perangkat</h1>
            <p class="mt-1 text-slate-500">Daftar seluruh perangkat milik karyawan.</p>
        </div>
        <a href="{{ route('admin.perangkat.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 hover:bg-indigo-700">
            <x-icon name="plus" class="h-5 w-5" /> Tambah Perangkat
        </a>
    </div>

    <form method="GET" action="{{ route('admin.perangkat.index') }}" class="mt-6 flex flex-wrap items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama, kode aset, nomor seri, atau pemilik..." class="{{ $input }} min-w-[240px] flex-1">
        <select name="jenis" class="{{ $input }}">
            <option value="">Semua jenis</option>
            @foreach ($jenis as $j)
                <option value="{{ $j->value }}" @selected($jenisDipilih === $j)>{{ $j->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Terapkan</button>
        @if ($q !== '' || $jenisDipilih)
            <a href="{{ route('admin.perangkat.index') }}" class="text-sm text-slate-500 hover:underline">Reset</a>
        @endif
    </form>

    <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-50 text-xs font-medium text-slate-600">
                        <th class="px-4 py-3">Perangkat</th>
                        <th class="px-4 py-3">Jenis</th>
                        <th class="px-4 py-3">Kode Aset / No. Seri</th>
                        <th class="px-4 py-3">Pemilik</th>
                        <th class="px-4 py-3">Lokasi</th>
                        <th class="px-4 py-3 text-center">Ticket</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($perangkat as $p)
                        <tr class="border-t border-slate-100 align-middle">
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-900">{{ $p->nama_perangkat }}</div>
                                @if ($p->merek || $p->model)
                                    <div class="text-xs text-slate-500">{{ trim($p->merek . ' ' . $p->model) }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $p->jenis->label() }}</td>
                            <td class="px-4 py-3 text-xs text-slate-600">
                                <div>{{ $p->kode_aset ?? '-' }}</div>
                                <div class="text-slate-500">{{ $p->nomor_seri ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3">{{ $p->karyawan->user->nama }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $p->lokasi ?? '-' }}</td>
                            <td class="px-4 py-3 text-center">{{ $p->tickets_count }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.perangkat.edit', $p) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                        <x-icon name="pencil" class="h-4 w-4" /> Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.perangkat.destroy', $p) }}"
                                          onsubmit="return confirm('Hapus perangkat {{ $p->nama_perangkat }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50">
                                            <x-icon name="trash" class="h-4 w-4" /> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-10 text-center text-slate-500">Tidak ada perangkat yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-halaman :paginator="$perangkat" />
    </div>
@endsection
