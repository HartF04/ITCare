@extends('layouts.app')

@section('title', $ticket->nomor_ticket)

@section('content')
    @php
        use App\Support\Tanggal;
        use Illuminate\Support\Str;

        $delay = $ticket->delayAktif;
        $pengguna = auth()->user();
        $kembali = match (true) {
            $pengguna->isSuperadmin() => route('admin.tickets.index'),
            $pengguna->isTeknisi() => route('teknisi.dashboard'),
            default => route('karyawan.tickets.index'),
        };
        $inisial = fn ($nama) => Str::upper(Str::substr($nama, 0, 1));

        $paletKategori = [
            'bg-sky-50 text-sky-700 ring-sky-600/20',
            'bg-violet-50 text-violet-700 ring-violet-600/20',
            'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'bg-amber-50 text-amber-700 ring-amber-600/20',
            'bg-rose-50 text-rose-700 ring-rose-600/20',
        ];
        $warnaKategori = $paletKategori[abs(crc32($ticket->kategori->nama_kategori)) % count($paletKategori)];

        // Riwayat aktivitas: perubahan status digabung dengan komentar, terbaru di atas.
        $aktivitas = collect();
        foreach ($ticket->riwayat as $r) {
            $aktivitas->push(['waktu' => $r->waktu_perubahan, 'jenis' => 'status', 'item' => $r]);
        }
        foreach ($ticket->komentar as $k) {
            $aktivitas->push(['waktu' => $k->waktu_komentar, 'jenis' => 'komentar', 'item' => $k]);
        }
        $aktivitas = $aktivitas->sortByDesc(fn ($a) => $a['waktu']->getTimestamp())->values();

        $tombolPutih = 'inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50';
        $kartu = 'rounded-2xl border border-slate-200 bg-white p-6 shadow-sm';
    @endphp

    <a href="{{ $kembali }}" class="inline-flex items-center gap-2 text-sm text-indigo-600 hover:underline">
        <x-icon name="arrow-right" class="h-4 w-4 rotate-180" /> Kembali ke Daftar
    </a>

    @if (session('status'))
        <div class="mt-3 rounded-xl bg-emerald-50 px-4 py-2.5 text-sm text-emerald-800">{{ session('status') }}</div>
    @endif
    @if (session('error'))
        <div class="mt-3 rounded-xl bg-red-50 px-4 py-2.5 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    {{-- ============ JUDUL + TOMBOL ============ --}}
    <div class="mt-3 flex flex-wrap items-start justify-between gap-4">
        <div class="min-w-0">
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">{{ $ticket->judul }}</h1>
            <div class="mt-2 flex flex-wrap items-center gap-3 text-sm">
                <span class="font-mono text-slate-600">#{{ $ticket->nomor_ticket }}</span>
                <x-status-badge :status="$ticket->status" />
                <x-priority-badge :prioritas="$ticket->prioritas" />
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @can('update', $ticket)
                <a href="{{ route('karyawan.tickets.edit', $ticket) }}" class="{{ $tombolPutih }}">
                    <x-icon name="pencil" class="h-4 w-4" /> Edit
                </a>
            @endcan
            @can('delete', $ticket)
                <form method="POST" action="{{ route('karyawan.tickets.destroy', $ticket) }}"
                      onsubmit="return confirm('Hapus ticket {{ $ticket->nomor_ticket }}? Tindakan ini tidak dapat dibatalkan.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl border border-red-200 bg-white px-4 py-2.5 text-sm font-medium text-red-600 shadow-sm hover:bg-red-50">
                        <x-icon name="trash" class="h-4 w-4" /> Hapus
                    </button>
                </form>
            @endcan
            @can('unduhLaporan', $ticket)
                <a href="{{ route('tickets.laporan', $ticket) }}" class="{{ $tombolPutih }}">
                    <x-icon name="download" class="h-4 w-4" /> Unduh PDF
                </a>
            @endcan
            <a href="#komentar" id="tombol-komentar" class="{{ $tombolPutih }}">
                <x-icon name="chat" class="h-4 w-4" /> Komentar
            </a>
            @include('tickets._ubah-status')
        </div>
    </div>

    {{-- ============ INFO DELAY ============ --}}
    @if ($delay)
        <div class="mt-5 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
            <div class="font-semibold">Ticket sedang ditunda</div>
            <div class="mt-1">{{ $delay->alasan->nama_alasan }}</div>
            <div class="mt-1">{{ $delay->catatan_alasan }}</div>
            <div class="mt-2 text-xs text-amber-800">
                Ditunda sejak {{ Tanggal::pendek($delay->waktu_mulai_delay) }}
                &middot; Estimasi dilanjutkan {{ Tanggal::pendek($delay->estimasi_dilanjutkan) }}
            </div>
            @if ($delay->isOverdue())
                <span class="mt-2 inline-block rounded bg-red-100 px-1.5 py-0.5 text-xs font-medium text-red-700">Lewat estimasi</span>
            @endif
        </div>
    @endif

    <div class="mt-6 grid gap-6 lg:grid-cols-3">

        {{-- ================= KOLOM KIRI ================= --}}
        <div class="space-y-6 lg:col-span-2">

            {{-- Deskripsi + lampiran --}}
            <section class="{{ $kartu }}">
                <h2 class="flex items-center gap-3 text-lg font-semibold">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-100 text-blue-600"><x-icon name="file" class="h-5 w-5" /></span>
                    Deskripsi Masalah
                </h2>
                <p class="mt-4 whitespace-pre-line break-words text-[15px] leading-relaxed">{{ $ticket->deskripsi }}</p>

                <div class="mt-5 border-t border-slate-100 pt-5">
                    <h3 class="flex items-center gap-2 text-base font-semibold">
                        <x-icon name="paperclip" class="h-5 w-5 text-slate-600" /> Lampiran
                    </h3>
                    @forelse ($ticket->lampiran as $berkas)
                        <div class="mt-3 flex max-w-xl items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-blue-600"><x-icon name="file" class="h-5 w-5" /></span>
                                <div class="min-w-0">
                                    <div class="truncate text-sm font-medium">{{ $berkas->nama_file }}</div>
                                    <div class="text-xs text-slate-500">{{ $berkas->ukuranKb() }} KB &bull; {{ Tanggal::pendek($berkas->waktu_unggah) }}</div>
                                </div>
                            </div>
                            <a href="{{ route('tickets.lampiran', [$ticket, $berkas]) }}" class="rounded-lg p-2 text-slate-600 hover:bg-white" aria-label="Unduh {{ $berkas->nama_file }}">
                                <x-icon name="download" class="h-5 w-5" />
                            </a>
                        </div>
                    @empty
                        <p class="mt-2 text-sm text-slate-500">Tidak ada lampiran.</p>
                    @endforelse
                </div>
            </section>

            {{-- Penanganan --}}
            @if ($ticket->penanganan->isNotEmpty())
                <section class="{{ $kartu }}">
                    <h2 class="flex items-center gap-3 text-lg font-semibold">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-violet-100 text-violet-600"><x-icon name="wrench" class="h-5 w-5" /></span>
                        Penanganan
                    </h2>
                    @foreach ($ticket->penanganan as $catatan)
                        <div class="mt-4 border-t border-slate-100 pt-4 text-sm first:border-t-0 first:pt-0">
                            <div class="text-xs text-slate-500">{{ $catatan->teknisi->user->nama }} &middot; {{ Tanggal::pendek($catatan->waktu_catat) }}</div>
                            <div class="mt-1"><span class="font-medium">Diagnosis:</span> {{ $catatan->diagnosis }}</div>
                            <div class="mt-1"><span class="font-medium">Tindakan perbaikan:</span> {{ $catatan->tindakan_perbaikan ?? 'Belum ada' }}</div>
                        </div>
                    @endforeach
                </section>
            @endif

            {{-- Komentar --}}
            <section id="komentar" class="{{ $kartu }} scroll-mt-24">
                <h2 class="flex items-center gap-3 text-lg font-semibold">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-100 text-indigo-600"><x-icon name="chat" class="h-5 w-5" /></span>
                    Komentar
                    <span class="text-sm font-normal text-slate-500">({{ $ticket->komentar->count() }})</span>
                </h2>

                <div class="mt-4 space-y-4">
                    @forelse ($ticket->komentar as $k)
                        @php $pelapor = (int) $k->id_user === (int) $ticket->id_karyawan; @endphp
                        <div class="flex gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-sm font-semibold text-white {{ $pelapor ? 'bg-blue-500' : 'bg-[#0b2a6b]' }}">
                                {{ $inisial($k->penulis->nama) }}
                            </span>
                            <div class="min-w-0 flex-1 rounded-xl bg-slate-50 px-4 py-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-semibold">{{ $k->penulis->nama }}</span>
                                        <span class="rounded-full px-2 py-0.5 text-[11px] font-medium {{ $pelapor ? 'bg-sky-100 text-sky-700' : 'bg-indigo-100 text-indigo-700' }}">{{ $pelapor ? 'Pelapor' : 'Teknisi' }}</span>
                                    </div>
                                    <span class="text-xs text-slate-500">{{ Tanggal::pendek($k->waktu_komentar) }}</span>
                                </div>
                                <p class="mt-1 whitespace-pre-line break-words text-sm">{{ $k->isi }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Belum ada komentar.</p>
                    @endforelse
                </div>

                @can('komentar', $ticket)
                    <form method="POST" action="{{ route('tickets.komentar', $ticket) }}" class="mt-5 flex items-center gap-3 border-t border-slate-100 pt-5">
                        @csrf
                        <input id="isi-komentar" name="isi" type="text" required maxlength="2000" value="{{ old('isi') }}"
                               placeholder="Tulis komentar..." autocomplete="off"
                               class="block w-full rounded-xl border bg-white px-4 py-3 text-sm placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 {{ $errors->getBag('komentar')->has('isi') ? 'border-red-500' : 'border-slate-300' }}">
                        <button type="submit" aria-label="Kirim komentar"
                                class="flex h-12 w-14 shrink-0 items-center justify-center rounded-xl bg-indigo-600 text-white hover:bg-indigo-700">
                            <x-icon name="send" class="h-5 w-5" />
                        </button>
                    </form>
                    @error('isi', 'komentar') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                @else
                    <p class="mt-5 border-t border-slate-100 pt-5 text-sm text-slate-500">Komentar ditutup karena ticket sudah selesai atau dibatalkan.</p>
                @endcan
            </section>

            {{-- Riwayat delay --}}
            @if ($ticket->delays->isNotEmpty())
                <section class="{{ $kartu }}">
                    <h2 class="flex items-center gap-3 text-lg font-semibold">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-orange-100 text-orange-500"><x-icon name="alert" class="h-5 w-5" /></span>
                        Riwayat Delay
                    </h2>
                    @foreach ($ticket->delays as $d)
                        @php $menit = $d->durasiMenit(); @endphp
                        <div class="mt-4 border-t border-slate-100 pt-4 text-sm first:border-t-0 first:pt-0">
                            <div class="font-medium">{{ $d->alasan->nama_alasan }}</div>
                            <div>{{ $d->catatan_alasan }}</div>
                            <div class="mt-1 text-xs text-slate-500">
                                Oleh {{ $d->teknisi->user->nama }}
                                &middot; {{ Tanggal::pendek($d->waktu_mulai_delay) }}
                                &rarr; {{ $d->waktu_selesai_delay ? Tanggal::pendek($d->waktu_selesai_delay) : 'masih berjalan' }}
                                &middot; durasi {{ intdiv($menit, 60) }} jam {{ $menit % 60 }} menit
                            </div>
                        </div>
                    @endforeach
                </section>
            @endif
        </div>

        {{-- ================= KOLOM KANAN ================= --}}
        <div class="space-y-6">

            {{-- Informasi ticket --}}
            <section class="{{ $kartu }}">
                <h2 class="flex items-center gap-3 text-lg font-semibold">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-100 text-blue-600"><x-icon name="info" class="h-5 w-5" /></span>
                    Informasi Ticket
                </h2>

                <dl class="mt-5 grid grid-cols-[100px_10px_1fr] items-center gap-y-3.5 text-sm">
                    <dt class="text-slate-500">No. Ticket</dt><dd class="text-slate-400">:</dd>
                    <dd class="flex items-center gap-2 font-medium">
                        <span>{{ $ticket->nomor_ticket }}</span>
                        <button type="button" id="salin-nomor" data-nomor="{{ $ticket->nomor_ticket }}" class="rounded p-1 text-slate-500 hover:bg-slate-100" aria-label="Salin nomor ticket">
                            <x-icon name="copy" class="h-4 w-4" />
                        </button>
                        <span id="tersalin" class="hidden text-xs font-normal text-emerald-600">Tersalin</span>
                    </dd>

                    <dt class="text-slate-500">Kategori</dt><dd class="text-slate-400">:</dd>
                    <dd><span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $warnaKategori }}">{{ $ticket->kategori->nama_kategori }}</span></dd>

                    <dt class="text-slate-500">Prioritas</dt><dd class="text-slate-400">:</dd>
                    <dd><x-priority-badge :prioritas="$ticket->prioritas" /></dd>

                    <dt class="text-slate-500">Status</dt><dd class="text-slate-400">:</dd>
                    <dd><x-status-badge :status="$ticket->status" /></dd>

                    <dt class="text-slate-500">Tanggal Dibuat</dt><dd class="text-slate-400">:</dd>
                    <dd>{{ Tanggal::pendek($ticket->tanggal_dibuat) }}</dd>

                    <dt class="text-slate-500">Pelapor</dt><dd class="text-slate-400">:</dd>
                    <dd class="flex items-center gap-1.5"><x-icon name="user" class="h-4 w-4 text-slate-500" /> {{ $ticket->karyawan->user->nama }}</dd>

                    <dt class="text-slate-500">Divisi</dt><dd class="text-slate-400">:</dd>
                    <dd>{{ $ticket->karyawan->departemen }}</dd>

                    @if ($ticket->lokasi_gangguan)
                        <dt class="text-slate-500">Lokasi</dt><dd class="text-slate-400">:</dd>
                        <dd>{{ $ticket->lokasi_gangguan }}</dd>
                    @endif

                    <dt class="text-slate-500">Perangkat</dt><dd class="text-slate-400">:</dd>
                    <dd>
                        @if ($ticket->perangkat)
                            {{ $ticket->perangkat->nama_perangkat }}
                            <div class="text-xs text-slate-500">
                                {{ $ticket->perangkat->jenis->label() }}
                                @if ($ticket->perangkat->merek || $ticket->perangkat->model)
                                    &middot; {{ trim($ticket->perangkat->merek . ' ' . $ticket->perangkat->model) }}
                                @endif
                                @if ($ticket->perangkat->kode_aset)
                                    &middot; {{ $ticket->perangkat->kode_aset }}
                                @endif
                            </div>
                        @else
                            <span class="text-slate-500">Tidak ada perangkat terkait</span>
                        @endif
                    </dd>

                    @if ($ticket->tanggal_selesai)
                        <dt class="text-slate-500">Selesai</dt><dd class="text-slate-400">:</dd>
                        <dd>{{ Tanggal::pendek($ticket->tanggal_selesai) }}</dd>
                    @endif
                </dl>
            </section>

            {{-- Penugasan --}}
            <section class="{{ $kartu }}">
                <h2 class="flex items-center gap-3 text-lg font-semibold">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-100 text-indigo-600"><x-icon name="user" class="h-5 w-5" /></span>
                    Penugasan
                </h2>

                <dl class="mt-5 grid grid-cols-[100px_10px_1fr] items-center gap-y-3.5 text-sm">
                    <dt class="text-slate-500">Teknisi</dt><dd class="text-slate-400">:</dd>
                    <dd class="flex items-center gap-2">
                        @if ($ticket->teknisi)
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#0b2a6b] text-xs font-semibold text-white">{{ $inisial($ticket->teknisi->user->nama) }}</span>
                            <span class="font-medium">{{ $ticket->teknisi->user->nama }}</span>
                        @else
                            <span class="text-slate-500">Belum diambil</span>
                        @endif
                    </dd>

                    @if ($ticket->estimasi_durasi_menit)
                        <dt class="text-slate-500">Estimasi kerja</dt><dd class="text-slate-400">:</dd>
                        <dd>{{ \App\Support\Durasi::label($ticket->estimasi_durasi_menit) }}</dd>

                        @if ($ticket->diambil_pada)
                            @php
                                $tenggat = $ticket->tenggat();
                                $lewatTenggat = $tenggat && $tenggat->isPast()
                                    && in_array($ticket->status, [\App\Enums\StatusTicket::InProgress, \App\Enums\StatusTicket::Delayed], true);
                            @endphp
                            <dt class="text-slate-500">Diambil</dt><dd class="text-slate-400">:</dd>
                            <dd>{{ Tanggal::pendek($ticket->diambil_pada) }}</dd>

                            <dt class="text-slate-500">Tenggat</dt><dd class="text-slate-400">:</dd>
                            <dd class="flex flex-wrap items-center gap-2">
                                <x-icon name="calendar" class="h-4 w-4 text-slate-500" />
                                <span>{{ Tanggal::pendek($tenggat) }}</span>
                                @if ($lewatTenggat)
                                    <span class="rounded bg-red-100 px-1.5 py-0.5 text-xs font-medium text-red-700">Lewat tenggat</span>
                                @endif
                            </dd>
                        @endif
                    @endif

                    @if ($delay)
                        <dt class="text-slate-500">Estimasi lanjut</dt><dd class="text-slate-400">:</dd>
                        <dd class="flex items-center gap-2">
                            <x-icon name="calendar" class="h-4 w-4 text-slate-500" />
                            <span>{{ Tanggal::pendek($delay->estimasi_dilanjutkan) }}</span>
                            <x-icon name="clock" class="h-4 w-4 {{ $delay->isOverdue() ? 'text-red-500' : 'text-amber-500' }}" />
                        </dd>
                    @endif
                </dl>
            </section>

            {{-- Riwayat aktivitas --}}
            <section class="{{ $kartu }}">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="flex items-center gap-3 text-lg font-semibold">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-100 text-indigo-600"><x-icon name="history" class="h-5 w-5" /></span>
                        Riwayat Aktivitas
                    </h2>
                    @if ($aktivitas->count() > 4)
                        <button type="button" id="lihat-semua" class="inline-flex items-center gap-1 text-xs font-medium text-indigo-600 hover:underline">
                            <span id="lihat-semua-teks">Lihat Semua</span> <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                        </button>
                    @endif
                </div>

                <ol class="relative mt-5 space-y-5 border-l border-slate-200 pl-5">
                    @foreach ($aktivitas as $a)
                        @php $lebih = $loop->iteration > 4; @endphp
                        <li class="relative {{ $lebih ? 'hidden' : '' }}" @if ($lebih) data-lebih @endif>
                            <span class="absolute -left-[26px] top-1 h-3 w-3 rounded-full ring-4 ring-white {{ $loop->first ? 'bg-indigo-600' : 'bg-slate-300' }}"></span>
                            <div class="text-xs text-slate-500">{{ Tanggal::pendek($a['waktu']) }}</div>

                            @if ($a['jenis'] === 'komentar')
                                <div class="text-sm font-medium">Komentar oleh <span class="text-indigo-600">{{ $a['item']->penulis->nama }}</span></div>
                                <div class="text-xs text-slate-500">{{ Str::limit($a['item']->isi, 70) }}</div>
                            @else
                                @php $r = $a['item']; @endphp
                                <div class="text-sm font-medium">
                                    @if ($r->status_lama === null)
                                        Ticket dibuat oleh <span class="text-indigo-600">{{ $r->pengubah->nama }}</span>
                                    @elseif ($r->status_lama === $r->status_baru)
                                        Ticket diperbarui oleh <span class="text-indigo-600">{{ $r->pengubah->nama }}</span>
                                    @else
                                        {{ $r->status_lama->label() }} &rarr; {{ $r->status_baru->label() }} oleh <span class="text-indigo-600">{{ $r->pengubah->nama }}</span>
                                    @endif
                                </div>
                                @if ($r->catatan && $r->status_lama !== null)
                                    <div class="text-xs text-slate-500">{{ $r->catatan }}</div>
                                @endif
                            @endif
                        </li>
                    @endforeach
                </ol>
            </section>
        </div>
    </div>

    <script>
        (function () {
            // Salin nomor ticket.
            const salin = document.getElementById('salin-nomor');
            const tersalin = document.getElementById('tersalin');
            salin.addEventListener('click', function () {
                const nomor = salin.dataset.nomor;
                const selesai = function () {
                    tersalin.classList.remove('hidden');
                    setTimeout(function () { tersalin.classList.add('hidden'); }, 1500);
                };
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(nomor).then(selesai);
                } else {
                    const t = document.createElement('textarea');
                    t.value = nomor;
                    document.body.appendChild(t);
                    t.select();
                    document.execCommand('copy');
                    document.body.removeChild(t);
                    selesai();
                }
            });

            // Lihat semua / ringkas riwayat aktivitas.
            const semua = document.getElementById('lihat-semua');
            if (semua) {
                let terbuka = false;
                semua.addEventListener('click', function () {
                    terbuka = !terbuka;
                    document.querySelectorAll('[data-lebih]').forEach(function (li) { li.classList.toggle('hidden', !terbuka); });
                    document.getElementById('lihat-semua-teks').textContent = terbuka ? 'Lihat Ringkas' : 'Lihat Semua';
                });
            }

            // Tombol "Komentar": fokus ke kolom komentar.
            const kolom = document.getElementById('isi-komentar');
            document.getElementById('tombol-komentar').addEventListener('click', function () {
                if (kolom) { setTimeout(function () { kolom.focus(); }, 350); }
            });

            @if ($errors->getBag('komentar')->any())
                document.getElementById('komentar').scrollIntoView();
            @endif
        })();
    </script>
@endsection
