@extends('layouts.app')

@section('title', 'Tambah Perangkat')

@section('content')
    @php
        $input = 'mt-1.5 block w-full rounded-full border bg-white px-5 py-2.5 text-sm placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500';
    @endphp

    <div class="mx-auto max-w-2xl">
        <a href="{{ route('karyawan.tickets.create') }}" class="text-sm text-indigo-600 hover:underline">&larr; Kembali ke Buat Ticket</a>

        <form method="POST" action="{{ route('karyawan.perangkat.store') }}"
              class="mt-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf

            <div class="border-b border-slate-100 pb-4">
                <h1 class="text-lg font-semibold">Tambah Perangkat</h1>
                <p class="text-xs text-slate-500">Daftarkan perangkat untuk kebutuhan pelaporan IT.</p>
            </div>

            <div class="mt-5 space-y-5">
                <div>
                    <label for="nama_perangkat" class="block text-sm font-semibold">Nama perangkat <span class="text-red-500">*</span></label>
                    <input id="nama_perangkat" name="nama_perangkat" type="text" value="{{ old('nama_perangkat') }}" maxlength="100" required
                           placeholder="Contoh: Laptop Lenovo ThinkPad T14"
                           class="{{ $input }} {{ $errors->has('nama_perangkat') ? 'border-red-500' : 'border-slate-300' }}">
                    @error('nama_perangkat') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="jenis" class="block text-sm font-semibold">Jenis perangkat <span class="text-red-500">*</span></label>
                        <select id="jenis" name="jenis" required
                                class="{{ $input }} {{ $errors->has('jenis') ? 'border-red-500' : 'border-slate-300' }}">
                            <option value="">Pilih jenis</option>
                            @foreach ($jenis as $item)
                                <option value="{{ $item->value }}" @selected(old('jenis') === $item->value)>{{ $item->label() }}</option>
                            @endforeach
                        </select>
                        @error('jenis') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="kode_aset" class="block text-sm font-semibold">Kode aset</label>
                        <input id="kode_aset" name="kode_aset" type="text" value="{{ old('kode_aset') }}" maxlength="50"
                               placeholder="Contoh: IT-LPT-001"
                               class="{{ $input }} {{ $errors->has('kode_aset') ? 'border-red-500' : 'border-slate-300' }}">
                        @error('kode_aset') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="merek" class="block text-sm font-semibold">Merek</label>
                        <input id="merek" name="merek" type="text" value="{{ old('merek') }}" maxlength="50"
                               placeholder="Contoh: Lenovo"
                               class="{{ $input }} border-slate-300">
                        @error('merek') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="model" class="block text-sm font-semibold">Model</label>
                        <input id="model" name="model" type="text" value="{{ old('model') }}" maxlength="50"
                               placeholder="Contoh: ThinkPad T14"
                               class="{{ $input }} border-slate-300">
                        @error('model') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="nomor_seri" class="block text-sm font-semibold">Nomor seri</label>
                    <input id="nomor_seri" name="nomor_seri" type="text" value="{{ old('nomor_seri') }}" maxlength="100"
                           placeholder="Serial Number"
                           class="{{ $input }} {{ $errors->has('nomor_seri') ? 'border-red-500' : 'border-slate-300' }}">
                    @error('nomor_seri') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="lokasi" class="block text-sm font-semibold">Lokasi perangkat</label>
                    <input id="lokasi" name="lokasi" type="text" value="{{ old('lokasi') }}" maxlength="100"
                           placeholder="Contoh: Lantai 2 - Ruang IT"
                           class="{{ $input }} border-slate-300">
                    @error('lokasi') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-3 border-t border-slate-100 pt-4">
                <a href="{{ route('karyawan.tickets.create') }}" class="rounded-full border border-slate-300 px-5 py-2 text-sm text-slate-700 hover:bg-slate-100">Batal</a>
                <button type="submit" class="rounded-full bg-indigo-600 px-5 py-2 text-sm font-medium text-white hover:bg-indigo-700">Simpan perangkat</button>
            </div>
        </form>
    </div>
@endsection
