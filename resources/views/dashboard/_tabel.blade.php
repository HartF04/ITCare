{{--
    Tabel daftar ticket.
    Variabel: $tickets, $mode ('karyawan'|'teknisi'), $judulTabel, $semuaUrl (boleh null), $q
--}}
@php
    $tabs = collect(\App\Enums\StatusTicket::cases())
        ->filter(fn ($s) => $tickets->contains(fn ($t) => $t->status === $s))
        ->values();

    $paletKategori = [
        'bg-sky-50 text-sky-700 ring-sky-600/20',
        'bg-violet-50 text-violet-700 ring-violet-600/20',
        'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        'bg-amber-50 text-amber-700 ring-amber-600/20',
        'bg-rose-50 text-rose-700 ring-rose-600/20',
    ];
    $kolomOrang = $mode === 'teknisi' ? 'Pelapor' : 'Teknisi';

    $pengguna = auth()->user();
    $bebanSvc = app(\App\Services\BebanTeknisiService::class);
    $batasAktif = $pengguna->isTeknisi() ? $bebanSvc->batas() : 0;
    $bebanPenuh = $pengguna->isTeknisi() && $bebanSvc->aktif((int) $pengguna->id_user) >= $batasAktif;
@endphp

<section id="daftar-tiket" class="mt-6 rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 px-5 pt-5">
        <h2 class="flex items-center gap-2 text-lg font-semibold">
            <x-icon name="list" class="h-5 w-5 text-indigo-600" /> {{ $judulTabel }}
        </h2>

        <div class="flex flex-wrap items-center gap-1 rounded-full bg-slate-50 p-1 text-sm">
            <button type="button" data-filter="" class="rounded-full bg-indigo-600 px-4 py-1.5 font-semibold text-white">Semua</button>
            @foreach ($tabs as $status)
                <button type="button" data-filter="{{ $status->value }}" class="rounded-full px-4 py-1.5 text-slate-600 hover:bg-slate-100">{{ $status->label() }}</button>
            @endforeach
        </div>
    </div>

    <div class="mt-4 overflow-x-auto px-3 pb-3">
        <table id="tabel-ticket" class="min-w-full text-left text-sm">
            <thead>
                <tr class="bg-slate-50 text-xs font-medium text-slate-600">
                    <th class="rounded-l-lg px-3 py-3">No. Ticket</th>
                    <th class="px-3 py-3">Judul Ticket</th>
                    <th class="px-3 py-3">Kategori</th>
                    <th class="px-3 py-3">Prioritas</th>
                    <th class="px-3 py-3">Status</th>
                    <th class="px-3 py-3">Tanggal Dibuat</th>
                    <th class="px-3 py-3">{{ $kolomOrang }}</th>
                    <th class="rounded-r-lg px-3 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tickets as $ticket)
                    @php
                        $delay = $ticket->delayAktif;
                        $orang = $mode === 'teknisi'
                            ? $ticket->karyawan->user->nama
                            : ($ticket->teknisi?->user?->nama ?? 'Belum diambil');
                        $warnaKategori = $paletKategori[abs(crc32($ticket->kategori->nama_kategori)) % count($paletKategori)];
                    @endphp
                    <tr data-row data-status="{{ $ticket->status->value }}"
                        data-cari="{{ \Illuminate\Support\Str::lower($ticket->nomor_ticket . ' ' . $ticket->judul . ' ' . $ticket->kategori->nama_kategori . ' ' . $orang) }}"
                        class="border-t border-slate-100 align-top">
                        <td class="whitespace-nowrap px-3 py-3.5 font-mono text-xs text-slate-600">
                            <a href="{{ route('tickets.show', $ticket) }}" class="hover:text-indigo-600">{{ $ticket->nomor_ticket }}</a>
                        </td>
                        <td class="px-3 py-3.5">
                            <a href="{{ route('tickets.show', $ticket) }}" class="font-medium text-slate-900 hover:text-indigo-600">{{ $ticket->judul }}</a>
                        </td>
                        <td class="px-3 py-3.5">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $warnaKategori }}">{{ $ticket->kategori->nama_kategori }}</span>
                        </td>
                        <td class="px-3 py-3.5"><x-priority-badge :prioritas="$ticket->prioritas" /></td>
                        <td class="px-3 py-3.5">
                            <x-status-badge :status="$ticket->status" />
                            @if ($delay)
                                <div class="mt-1 text-[11px] text-amber-700">
                                    Estimasi {{ \App\Support\Tanggal::pendek($delay->estimasi_dilanjutkan) }}
                                </div>
                                @if ($delay->isOverdue())
                                    <span class="mt-0.5 inline-block rounded bg-red-100 px-1.5 py-0.5 text-[11px] font-medium text-red-700">Lewat estimasi</span>
                                @endif
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-3 py-3.5 text-slate-600">{{ \App\Support\Tanggal::pendek($ticket->tanggal_dibuat) }}</td>
                        <td class="whitespace-nowrap px-3 py-3.5">
                            <span class="inline-flex items-center gap-1.5">
                                <x-icon name="user" class="h-4 w-4 text-slate-500" /> {{ $orang }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-3 py-3.5 text-right">
                            <div class="inline-flex items-center gap-1">
                                <a href="{{ route('tickets.show', $ticket) }}"
                                   class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                    <x-icon name="eye" class="h-4 w-4 text-indigo-600" /> Lihat
                                </a>

                                @canany(['update', 'delete', 'ambil', 'unduhLaporan'], $ticket)
                                    <details data-menu="tetap" class="relative text-left">
                                        <summary class="flex h-8 w-8 cursor-pointer list-none items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 [&::-webkit-details-marker]:hidden" aria-label="Menu aksi">
                                            <x-icon name="dots" class="h-5 w-5" />
                                        </summary>
                                        <div data-menu-panel class="z-50 w-44 rounded-xl border border-slate-200 bg-white py-1 shadow-lg">
                                            @can('ambil', $ticket)
                                                @if ($bebanPenuh)
                                                    <div class="flex items-center gap-2 px-3 py-2 text-sm text-slate-400" title="Batas {{ $batasAktif }} ticket aktif tercapai">
                                                        <x-icon name="wrench" class="h-4 w-4" /> Ambil (batas tercapai)
                                                    </div>
                                                @else
                                                    <a href="{{ route('tickets.show', ['ticket' => $ticket, 'ambil' => 1]) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                                        <x-icon name="wrench" class="h-4 w-4" /> Ambil ticket
                                                    </a>
                                                @endif
                                            @endcan
                                            @can('update', $ticket)
                                                <a href="{{ route('karyawan.tickets.edit', $ticket) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                                    <x-icon name="pencil" class="h-4 w-4" /> Edit
                                                </a>
                                            @endcan
                                            @can('delete', $ticket)
                                                <form method="POST" action="{{ route('karyawan.tickets.destroy', $ticket) }}"
                                                      onsubmit="return confirm('Hapus ticket {{ $ticket->nomor_ticket }}? Tindakan ini tidak dapat dibatalkan.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="flex w-full items-center gap-2 px-3 py-2 text-left text-sm text-red-600 hover:bg-red-50">
                                                        <x-icon name="trash" class="h-4 w-4" /> Hapus
                                                    </button>
                                                </form>
                                            @endcan
                                            @can('unduhLaporan', $ticket)
                                                <a href="{{ route('tickets.laporan', $ticket) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                                    <x-icon name="download" class="h-4 w-4" /> Unduh laporan PDF
                                                </a>
                                            @endcan
                                        </div>
                                    </details>
                                @endcanany
                            </div>
                        </td>
                    </tr>
                @endforeach

                <tr id="baris-kosong" class="{{ $tickets->isEmpty() ? '' : 'hidden' }}">
                    <td colspan="8" class="px-3 py-10 text-center text-slate-500">
                        {{ $tickets->isEmpty() ? 'Belum ada ticket.' : 'Tidak ada ticket yang cocok dengan pencarian atau filter.' }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="flex items-center justify-between border-t border-slate-100 px-5 py-3 text-xs text-slate-500">
        <span id="jumlah">{{ $tickets->count() }} ticket</span>
        @if ($semuaUrl)
            <a href="{{ $semuaUrl }}" class="font-medium text-indigo-600 hover:underline">Lihat semua</a>
        @endif
    </div>
</section>

<script>
    (function () {
        const baris = Array.from(document.querySelectorAll('#tabel-ticket [data-row]'));
        const tombol = Array.from(document.querySelectorAll('#daftar-tiket [data-filter]'));
        const cari = document.getElementById('cari-global');
        const jumlah = document.getElementById('jumlah');
        const kosong = document.getElementById('baris-kosong');
        const aktif = ['bg-indigo-600', 'text-white', 'font-semibold'];
        const nonaktif = ['text-slate-600', 'hover:bg-slate-100'];
        let filter = '';

        function terapkan() {
            const kata = cari ? cari.value.trim().toLowerCase() : '';
            let tampil = 0;

            baris.forEach(function (b) {
                const cocok = (filter === '' || b.dataset.status === filter)
                    && (kata === '' || b.dataset.cari.indexOf(kata) !== -1);
                b.classList.toggle('hidden', !cocok);
                if (cocok) { tampil++; }
            });

            jumlah.textContent = tampil + ' ticket';
            if (baris.length > 0) {
                kosong.classList.toggle('hidden', tampil !== 0);
                kosong.querySelector('td').textContent = 'Tidak ada ticket yang cocok dengan pencarian atau filter.';
            }
        }

        tombol.forEach(function (t) {
            t.addEventListener('click', function () {
                filter = t.dataset.filter;
                tombol.forEach(function (x) {
                    const dipilih = x === t;
                    aktif.forEach(function (c) { x.classList.toggle(c, dipilih); });
                    nonaktif.forEach(function (c) { x.classList.toggle(c, !dipilih); });
                });
                terapkan();
            });
        });

        tombol.forEach(function (x) {
            if (x.dataset.filter !== '') { return; }
            nonaktif.forEach(function (c) { x.classList.remove(c); });
        });

        if (cari) { cari.addEventListener('input', terapkan); }
        terapkan();
    })();
</script>
