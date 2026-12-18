{{--
    Isi dasbor (dipakai Karyawan dan Teknisi).
    Variabel: $mode, $salam, $subjudul, $bisaBuat, $kartu, $grafik, $donat, $tickets, $judulTabel, $semuaUrl, $q
--}}
@php
    $namaDepan = \Illuminate\Support\Str::before($salam, ' ');
@endphp

@if (session('status'))
    <div class="mb-4 rounded-xl bg-emerald-50 px-4 py-2.5 text-sm text-emerald-800">{{ session('status') }}</div>
@endif
@if (session('error'))
    <div class="mb-4 rounded-xl bg-red-50 px-4 py-2.5 text-sm text-red-700">{{ session('error') }}</div>
@endif

<div class="flex flex-wrap items-start justify-between gap-4">
    <div>
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Selamat Datang, {{ $namaDepan }} 👋</h1>
        <p class="mt-1 text-slate-500">{{ $subjudul }}</p>
    </div>
    @if ($bisaBuat)
        <a href="{{ route('karyawan.tickets.create') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 hover:bg-indigo-700">
            <x-icon name="ticket" class="h-5 w-5" /> Buat Ticket
        </a>
    @endif
</div>

@isset($beban)
    <x-beban-teknisi :beban="$beban" />
@endisset

{{-- ============ KARTU RINGKASAN ============ --}}
<div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($kartu as $i => $k)
        <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="relative z-10 flex items-start gap-4">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $k['kelas'] }}">
                    <x-icon :name="$k['ikon']" class="h-6 w-6" />
                </span>
                <div>
                    <div class="text-sm text-slate-600">{{ $k['label'] }}</div>
                    <div class="mt-1 text-3xl font-bold text-slate-900">{{ $k['nilai'] }}</div>
                </div>
            </div>
            <div class="relative z-10 mt-2 text-xs font-medium {{ $k['tren'] >= 0 ? 'text-emerald-600' : 'text-red-600' }}" title="Dibanding 7 hari sebelumnya">
                {{ $k['tren'] >= 0 ? '↑' : '↓' }} {{ $k['tren'] >= 0 ? '+' : '' }}{{ $k['tren'] }}%
            </div>
            <div class="pointer-events-none absolute bottom-0 right-0 w-1/2">
                <x-sparkline :data="$k['seri']" :warna="$k['warna']" :id="'k' . $i" />
            </div>
        </div>
    @endforeach
</div>

{{-- ============ GRAFIK + DONAT ============ --}}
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
                panel.forEach(function (p) {
                    p.classList.toggle('hidden', p.dataset.grafik !== t.dataset.rentang);
                });
            });
        });
    })();
</script>

@include('dashboard._tabel')
