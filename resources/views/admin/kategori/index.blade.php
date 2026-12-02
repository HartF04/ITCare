@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
    @php
        $input = 'rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20';
    @endphp

    <div class="mx-auto max-w-3xl">
        <x-flash />

        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Kategori Masalah</h1>
        <p class="mt-1 text-slate-500">Kategori yang dapat dipilih karyawan saat membuat ticket.</p>

        <form method="POST" action="{{ route('admin.kategori.store') }}" class="mt-6 flex flex-wrap items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            @csrf
            <input type="text" name="nama_kategori" value="{{ old('nama_kategori') }}" maxlength="50" required placeholder="Nama kategori baru, contoh: Email" class="{{ $input }} min-w-[220px] flex-1">
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                <x-icon name="plus" class="h-4 w-4" /> Tambah
            </button>
        </form>

        <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-50 text-xs font-medium text-slate-600">
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3 text-center">Dipakai</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kategori as $k)
                        <tr class="border-t border-slate-100 align-middle">
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('admin.kategori.update', $k) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="nama_kategori" value="{{ $k->nama_kategori }}" maxlength="50" required class="{{ $input }} w-full max-w-xs py-1.5">
                                    <button type="submit" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">Simpan</button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-center text-slate-600">{{ $k->tickets_count }} ticket</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end">
                                    <form method="POST" action="{{ route('admin.kategori.destroy', $k) }}"
                                          onsubmit="return confirm('Hapus kategori {{ $k->nama_kategori }}?')">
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
                        <tr><td colspan="3" class="px-4 py-10 text-center text-slate-500">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <p class="mt-3 text-xs text-slate-500">Kategori yang sudah dipakai pada ticket tidak dapat dihapus, tetapi namanya boleh diubah.</p>
    </div>
@endsection
