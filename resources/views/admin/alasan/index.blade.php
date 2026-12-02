@extends('layouts.app')

@section('title', 'Alasan Delay')

@section('content')
    @php
        $input = 'rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20';
    @endphp

    <div class="mx-auto max-w-3xl">
        <x-flash />

        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Alasan Delay</h1>
        <p class="mt-1 text-slate-500">Pilihan alasan yang tersedia bagi teknisi saat menunda ticket.</p>

        <form method="POST" action="{{ route('admin.alasan.store') }}" class="mt-6 flex flex-wrap items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            @csrf
            <input type="text" name="nama_alasan" value="{{ old('nama_alasan') }}" maxlength="100" required placeholder="Alasan baru, contoh: Menunggu persetujuan anggaran" class="{{ $input }} min-w-[240px] flex-1">
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                <x-icon name="plus" class="h-4 w-4" /> Tambah
            </button>
        </form>

        <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-50 text-xs font-medium text-slate-600">
                        <th class="px-4 py-3">Alasan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-center">Dipakai</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($alasan as $a)
                        <tr class="border-t border-slate-100 align-middle {{ $a->aktif ? '' : 'bg-slate-50/60' }}">
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('admin.alasan.update', $a) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="nama_alasan" value="{{ $a->nama_alasan }}" maxlength="100" required class="{{ $input }} w-full max-w-sm py-1.5">
                                    <button type="submit" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">Simpan</button>
                                </form>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium {{ $a->aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $a->aktif ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                    {{ $a->aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center text-slate-600">{{ $a->delays_count }} delay</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <form method="POST" action="{{ route('admin.alasan.toggle', $a) }}">
                                        @csrf
                                        <button type="submit" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                            {{ $a->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.alasan.destroy', $a) }}"
                                          onsubmit="return confirm('Hapus alasan {{ $a->nama_alasan }}?')">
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
                        <tr><td colspan="4" class="px-4 py-10 text-center text-slate-500">Belum ada alasan delay.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <p class="mt-3 text-xs text-slate-500">Alasan nonaktif tidak muncul di pilihan teknisi, tetapi delay lama yang memakainya tetap utuh. Alasan yang sudah dipakai tidak dapat dihapus.</p>
    </div>
@endsection
