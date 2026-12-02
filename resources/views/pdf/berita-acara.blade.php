<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Berita Acara {{ $ticket->nomor_ticket }}</title>
    <style>
        @page { margin: 34px 42px 56px 42px; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #111827; line-height: 1.45; }
        table { width: 100%; border-collapse: collapse; }
        .judul { text-align: center; font-size: 14px; font-weight: bold; letter-spacing: 0.6px; margin: 12px 0 2px; }
        .nomor-dok { text-align: center; font-size: 9.5px; color: #4b5563; margin-bottom: 8px; }
        .garis { border-bottom: 2px solid #1e3a8a; margin: 6px 0 2px; }
        h2 { font-size: 10.5px; background: #eef2ff; color: #1e3a8a; padding: 4px 8px; margin: 14px 0 6px; border-left: 3px solid #4f46e5; }
        .info td { padding: 3px 6px; vertical-align: top; border-bottom: 1px solid #e5e7eb; }
        .info td.l { width: 17%; color: #4b5563; }
        .grid th { background: #f3f4f6; text-align: left; padding: 4px 6px; border: 1px solid #d1d5db; font-size: 9px; }
        .grid td { padding: 4px 6px; border: 1px solid #d1d5db; vertical-align: top; }
        .kecil { font-size: 9px; color: #6b7280; }
        .hasil { padding: 8px 10px; margin-top: 6px; }
        .ttd { page-break-inside: avoid; margin-top: 8px; }
        .ttd td { width: 50%; text-align: center; vertical-align: top; padding: 0 14px; }
        .ruang-ttd { height: 78px; }
        .nama-ttd { border-top: 1px solid #111827; padding-top: 3px; font-weight: bold; }
        #footer { position: fixed; left: 0; right: 0; bottom: -32px; font-size: 8px; color: #6b7280; text-align: center; border-top: 1px solid #e5e7eb; padding-top: 4px; }
    </style>
</head>
<body>
    <div id="footer">
        Dokumen dibuat oleh sistem ITCare &middot; dicetak oleh {{ $pencetak->nama }} pada {{ $tanggalCetak }} &middot; {{ $perusahaan }}
    </div>

    {{-- ============ KOP ============ --}}
    <table>
        <tr>
            <td style="width: 60%; vertical-align: middle;">
                @if ($logo)
                    <img src="{{ $logo }}" alt="Logo" style="height: 34px; vertical-align: middle;">
                @endif
                <span style="font-size: 19px; font-weight: bold; color: #1e3a8a; vertical-align: middle;">ITCare</span><br>
                <span class="kecil">{{ $perusahaan }}</span>
            </td>
            <td style="width: 40%; text-align: right; vertical-align: middle;" class="kecil">
                Sistem Ticketing dan Penanganan Gangguan IT
            </td>
        </tr>
    </table>
    <div class="garis"></div>

    <div class="judul">BERITA ACARA PENANGANAN GANGGUAN IT</div>
    <div class="nomor-dok">No. Dokumen: BA/{{ $ticket->nomor_ticket }} &nbsp;&middot;&nbsp; Ticket {{ $ticket->nomor_ticket }}</div>

    {{-- ============ HASIL ============ --}}
    <div class="hasil" style="background: {{ $hasil['latar'] }}; border: 1.5px solid {{ $hasil['garis'] }}; color: {{ $hasil['teks'] }};">
        <div style="font-size: 9px;">HASIL PENANGANAN</div>
        <div style="font-size: 13px; font-weight: bold;">{{ $hasil['judul'] }}</div>
        <div style="margin-top: 2px;">{{ $hasil['uraian'] }}</div>
    </div>

    {{-- ============ 1. INFORMASI ============ --}}
    <h2>1. Informasi Ticket</h2>
    <table class="info">
        <tr>
            <td class="l">No. Ticket</td><td>{{ $ticket->nomor_ticket }}</td>
            <td class="l">Status</td><td>{{ $ticket->status->label() }}</td>
        </tr>
        <tr>
            <td class="l">Judul</td><td colspan="3"><strong>{{ $ticket->judul }}</strong></td>
        </tr>
        <tr>
            <td class="l">Kategori</td><td>{{ $ticket->kategori->nama_kategori }}</td>
            <td class="l">Prioritas</td><td>{{ $ticket->prioritas->label() }}</td>
        </tr>
        <tr>
            <td class="l">Dibuat</td><td>{{ \App\Support\Tanggal::pendek($ticket->tanggal_dibuat) }}</td>
            <td class="l">Selesai</td><td>{{ $ticket->tanggal_selesai ? \App\Support\Tanggal::pendek($ticket->tanggal_selesai) : '-' }}</td>
        </tr>
        <tr>
            <td class="l">Pelapor</td>
            <td>{{ $ticket->karyawan->user->nama }}<br><span class="kecil">NIP {{ $ticket->karyawan->nip }} &middot; {{ $ticket->karyawan->departemen }}</span></td>
            <td class="l">Teknisi</td>
            <td>{{ $teknisiNama ?? '-' }}@if ($teknisiSpesialisasi)<br><span class="kecil">{{ $teknisiSpesialisasi }}</span>@endif</td>
        </tr>
        <tr>
            <td class="l">Lokasi gangguan</td><td>{{ $ticket->lokasi_gangguan ?? '-' }}</td>
            <td class="l">Perangkat</td>
            <td>
                @if ($ticket->perangkat)
                    {{ $ticket->perangkat->nama_perangkat }}<br>
                    <span class="kecil">
                        {{ $ticket->perangkat->jenis->label() }}
                        @if ($ticket->perangkat->merek || $ticket->perangkat->model) &middot; {{ trim($ticket->perangkat->merek . ' ' . $ticket->perangkat->model) }}@endif
                        @if ($ticket->perangkat->kode_aset) &middot; {{ $ticket->perangkat->kode_aset }}@endif
                        @if ($ticket->perangkat->nomor_seri) &middot; SN {{ $ticket->perangkat->nomor_seri }}@endif
                    </span>
                @else
                    -
                @endif
            </td>
        </tr>
    </table>

    {{-- ============ 2. DESKRIPSI ============ --}}
    <h2>2. Deskripsi Masalah</h2>
    <div>{!! nl2br(e($ticket->deskripsi)) !!}</div>
    @if ($ticket->lampiran->isNotEmpty())
        <div class="kecil" style="margin-top: 4px;">
            Lampiran: {{ $ticket->lampiran->pluck('nama_file')->implode(', ') }}
        </div>
    @endif

    {{-- ============ 3. PENANGANAN ============ --}}
    <h2>3. Penanganan oleh Teknisi</h2>
    @if ($ticket->penanganan->isEmpty())
        <div class="kecil">Tidak ada catatan penanganan.</div>
    @else
        <table class="grid">
            <thead>
                <tr><th style="width: 17%;">Waktu</th><th style="width: 16%;">Teknisi</th><th style="width: 30%;">Diagnosis</th><th>Tindakan perbaikan</th></tr>
            </thead>
            <tbody>
                @foreach ($ticket->penanganan as $catatan)
                    <tr>
                        <td>{{ \App\Support\Tanggal::pendek($catatan->waktu_catat) }}</td>
                        <td>{{ $catatan->teknisi->user->nama }}</td>
                        <td>{!! nl2br(e($catatan->diagnosis)) !!}</td>
                        <td>{!! $catatan->tindakan_perbaikan ? nl2br(e($catatan->tindakan_perbaikan)) : '-' !!}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- ============ 4. DELAY ============ --}}
    @if ($ticket->delays->isNotEmpty())
        <h2>4. Riwayat Penundaan (Delay)</h2>
        <table class="grid">
            <thead>
                <tr><th style="width: 22%;">Alasan</th><th>Catatan</th><th style="width: 19%;">Mulai</th><th style="width: 19%;">Selesai</th><th style="width: 11%;">Durasi</th></tr>
            </thead>
            <tbody>
                @foreach ($ticket->delays as $d)
                    @php $menit = $d->durasiMenit(); @endphp
                    <tr>
                        <td>{{ $d->alasan->nama_alasan }}</td>
                        <td>{{ $d->catatan_alasan }}</td>
                        <td>{{ \App\Support\Tanggal::pendek($d->waktu_mulai_delay) }}</td>
                        <td>{{ $d->waktu_selesai_delay ? \App\Support\Tanggal::pendek($d->waktu_selesai_delay) : 'Belum selesai' }}</td>
                        <td>{{ intdiv($menit, 60) }} j {{ $menit % 60 }} m</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- ============ 5. RIWAYAT STATUS ============ --}}
    <h2>{{ $ticket->delays->isNotEmpty() ? '5' : '4' }}. Riwayat Status</h2>
    <table class="grid">
        <thead>
            <tr><th style="width: 19%;">Waktu</th><th style="width: 27%;">Perubahan</th><th style="width: 18%;">Oleh</th><th>Catatan</th></tr>
        </thead>
        <tbody>
            @foreach ($ticket->riwayat as $r)
                <tr>
                    <td>{{ \App\Support\Tanggal::pendek($r->waktu_perubahan) }}</td>
                    <td>
                        @if ($r->status_lama === null)
                            {{ $r->status_baru->label() }}
                        @elseif ($r->status_lama === $r->status_baru)
                            Diperbarui
                        @else
                            {{ $r->status_lama->label() }} &rarr; {{ $r->status_baru->label() }}
                        @endif
                    </td>
                    <td>{{ $r->pengubah->nama }}</td>
                    <td>{{ $r->catatan ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- ============ PENGESAHAN ============ --}}
    <h2>{{ $ticket->delays->isNotEmpty() ? '6' : '5' }}. Pengesahan</h2>
    <p class="kecil" style="margin: 0 0 6px;">
        Dengan menandatangani dokumen ini, para pihak menyatakan bahwa uraian di atas sesuai dengan penanganan yang dilakukan.
    </p>

    <table class="ttd">
        <tr>
            <td>
                <div>Teknisi IT</div>
                <div class="kecil">Yang menangani,</div>
                <div class="kecil" style="margin-top: 4px;">Tanggal: ............................</div>
                <div class="ruang-ttd"></div>
                <div class="nama-ttd">{{ $teknisiNama ?? '( ............................... )' }}</div>
                <div class="kecil">{{ $teknisiSpesialisasi ?: 'Teknisi IT' }}</div>
            </td>
            <td>
                <div>Pengguna (Pelapor)</div>
                <div class="kecil">Yang melaporkan,</div>
                <div class="kecil" style="margin-top: 4px;">Tanggal: ............................</div>
                <div class="ruang-ttd"></div>
                <div class="nama-ttd">{{ $ticket->karyawan->user->nama }}</div>
                <div class="kecil">NIP {{ $ticket->karyawan->nip }} &middot; {{ $ticket->karyawan->departemen }}</div>
            </td>
        </tr>
    </table>
</body>
</html>
