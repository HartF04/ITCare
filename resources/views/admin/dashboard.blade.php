@extends('layouts.app')

@section('title', 'Dashboard Super Admin')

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
        $peran = ['karyawan' => 'Karyawan', 'teknisi' => 'Teknisi IT', 'superadmin' => 'Super Admin'];
    @endphp

    <x-flash />

    <div>
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Dashboard Super Admin</h1>
        <p class="mt-1 text-slate-500">Pantau seluruh sistem ITCare: pengguna, perangkat, ticket, dan aktivitas.</p>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($kartu as $k)
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $k['kelas'] }}">
                        <x-icon :name="$k['ikon']" class="h-6 w-6" />
                    </span>
                    <div>
                        <div class="text-sm text-slate-600">{{ $k['label'] }}</div>
                        <div class="mt-1 text-3xl font-bold text-slate-900">{{ $k['nilai'] }}</div>
                        @if ($k['catatan'])
                            <div class="mt-0.5 text-xs text-slate-500">{{ $k['catatan'] }}</div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-4 lg:grid-cols-3">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="flex items-center gap-2 text-lg font-semibold">
                    <x-icon name="chart" class="h-5 w-5 text-indigo-600" /> Ringkasan Ticket
                </h2>
                <div id="rentang" class="flex items-center gap-1 rounded-full border border-slate-200 p-1 text-sm">
                    @foreach (array_keys($grafik) as $nama)
                        <button type="button" data-rentang="{{ $loop->index }}"
                                class="rounded-full px-3.5 py-1 {{ $loop->first ? 'bg-indigo-600 font-semibold text-white' : 'text-slate-600 hover:bg-slate-100' }}">{{ $nama }}</button>
                    @endforeach
                </div>
            </div>
            <div class="mt-3 flex items-center gap-5 text-xs text-slate-600">
                <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-blue-500"></span> Total Ticket</span>
                <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span> Selesai</span>
            </div>
            <div class="mt-2">
                @foreach ($grafik as $nama => $data)
                    <div data-grafik="{{ $loop->index }}" class="{{ $loop->first ? '' : 'hidden' }}">
                        <x-line-chart :labels="$data['labels']" :total="$data['total']" :selesai="$data['selesai']" :id="'g' . $loop->index" />
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="flex items-center gap-2 text-lg font-semibold">
                <x-icon name="bolt" class="h-5 w-5 text-indigo-600" /> Status Ticket
            </h2>
            <div class="mt-5">
                <x-donut :segmen="$donat['segmen']" :total="$donat['total']" />
            </div>
        </section>
    </div>

    <div class="mt-6 grid gap-4 lg:grid-cols-3">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="flex items-center gap-2 text-lg font-semibold">
                <x-icon name="users" class="h-5 w-5 text-indigo-600" /> Pengguna per Peran
            </h2>
            <ul class="mt-4 space-y-3 text-sm">
                @foreach ($peran as $kode => $label)
                    <li class="flex items-center justify-between">
                        <span class="text-slate-600">{{ $label }}</span>
                        <span class="font-semibold">{{ $perPeran[$kode] ?? 0 }}</span>
                    </li>
                @endforeach
            </ul>
            <a href="{{ route('admin.pengguna.index') }}" class="mt-5 inline-block text-sm font-medium text-indigo-600 hover:underline">Kelola pengguna</a>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-2">
            <div class="flex items-center justify-between">
                <h2 class="flex items-center gap-2 text-lg font-semibold">
                    <x-icon name="history" class="h-5 w-5 text-indigo-600" /> Aktivitas Terbaru
                </h2>
                <a href="{{ route('admin.log.index') }}" class="text-sm font-medium text-indigo-600 hover:underline">Lihat semua</a>
            </div>

            <ul class="mt-4 divide-y divide-slate-100 text-sm">
                @forelse ($log as $item)
                    <li class="flex items-start gap-3 py-2.5">
                        <span class="mt-0.5 shrink-0 rounded-full px-2 py-0.5 text-[11px] font-medium {{ $warnaAksi[$item->aksi] ?? 'bg-slate-100 text-slate-600' }}">{{ $item->aksi }}</span>
                        <div class="min-w-0 flex-1">
                            <div class="break-words">{{ $item->deskripsi }}</div>
                            <div class="text-xs text-slate-500">{{ $item->nama_user }} &middot; {{ \App\Support\Tanggal::pendek($item->waktu) }}</div>
                        </div>
                    </li>
                @empty
                    <li class="py-6 text-center text-slate-500">Belum ada aktivitas tercatat.</li>
                @endforelse
            </ul>
        </section>
    </div>

    <script>
        (function () {
            const tombol = Array.from(document.querySelectorAll('#rentang [data-rentang]'));
            const panel = Array.from(document.querySelectorAll('[data-grafik]'));
            const aktif = ['bg-indigo-600', 'font-semibold', 'text-white'];
            const nonaktif = ['text-slate-600', 'hover:bg-slate-100'];
            tombol.forEach(function (t) {
                t.addEventListener('click', function () {
                    tombol.forEach(function (x) {
                        const dipilih = x === t;
                        aktif.forEach(function (c) { x.classList.toggle(c, dipilih); });
                        nonaktif.forEach(function (c) { x.classList.toggle(c, !dipilih); });
                    });
                    panel.forEach(function (p) { p.classList.toggle('hidden', p.dataset.grafik !== t.dataset.rentang); });
                });
            });
        })();
    </script>
@endsection
