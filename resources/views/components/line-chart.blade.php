@props(['labels', 'total', 'selesai', 'id'])

@php
    $lebar = 720;
    $tinggi = 270;
    $kiri = 34;
    $kanan = 14;
    $atas = 14;
    $bawah = 30;
    $n = count($labels);

    $maks = max(4, max(array_merge($total, $selesai, [0])));
    $langkah = max(1, (int) ceil($maks / 4));
    $maks = $langkah * 4;

    $f = fn ($v) => number_format($v, 1, '.', '');
    $x = fn ($i) => $n > 1
        ? $kiri + ($lebar - $kiri - $kanan) * $i / ($n - 1)
        : $kiri + ($lebar - $kiri - $kanan) / 2;
    $y = fn ($v) => $atas + ($tinggi - $atas - $bawah) * (1 - $v / $maks);

    $jalur = function (array $data) use ($x, $y, $f): string {
        $bagian = [];
        foreach (array_values($data) as $i => $v) {
            $bagian[] = ($i === 0 ? 'M' : 'L') . $f($x($i)) . ' ' . $f($y($v));
        }

        return implode(' ', $bagian);
    };
    $luas = fn (array $data): string => $jalur($data) . ' L' . $f($x($n - 1)) . ' ' . $f($y(0)) . ' L' . $f($x(0)) . ' ' . $f($y(0)) . ' Z';

    $selang = $n <= 8 ? 1 : ($n <= 16 ? 2 : 5);
@endphp

<svg viewBox="0 0 {{ $lebar }} {{ $tinggi }}" class="h-auto w-full" role="img" aria-label="Grafik ringkasan ticket">
    <defs>
        <linearGradient id="gt-{{ $id }}" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#3b82f6" stop-opacity="0.25"/>
            <stop offset="1" stop-color="#3b82f6" stop-opacity="0"/>
        </linearGradient>
        <linearGradient id="gs-{{ $id }}" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#10b981" stop-opacity="0.25"/>
            <stop offset="1" stop-color="#10b981" stop-opacity="0"/>
        </linearGradient>
    </defs>

    @for ($t = 0; $t <= 4; $t++)
        @php $nilai = $t * $langkah; @endphp
        <line x1="{{ $kiri }}" x2="{{ $lebar - $kanan }}" y1="{{ $f($y($nilai)) }}" y2="{{ $f($y($nilai)) }}" stroke="#e2e8f0" stroke-width="1"/>
        <text x="{{ $kiri - 8 }}" y="{{ $f($y($nilai) + 4) }}" text-anchor="end" font-size="11" fill="#64748b">{{ $nilai }}</text>
    @endfor

    @foreach ($labels as $i => $label)
        @if ($i % $selang === 0 || $i === $n - 1)
            <text x="{{ $f($x($i)) }}" y="{{ $tinggi - 8 }}" text-anchor="middle" font-size="11" fill="#64748b">{{ $label }}</text>
        @endif
    @endforeach

    <path d="{{ $luas($total) }}" fill="url(#gt-{{ $id }})"/>
    <path d="{{ $luas($selesai) }}" fill="url(#gs-{{ $id }})"/>
    <path d="{{ $jalur($total) }}" fill="none" stroke="#3b82f6" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
    <path d="{{ $jalur($selesai) }}" fill="none" stroke="#10b981" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>

    @foreach ($total as $i => $v)
        <circle cx="{{ $f($x($i)) }}" cy="{{ $f($y($v)) }}" r="3.5" fill="#3b82f6" stroke="#fff" stroke-width="1.5">
            <title>{{ $labels[$i] }}: {{ $v }} ticket dibuat</title>
        </circle>
    @endforeach
    @foreach ($selesai as $i => $v)
        <circle cx="{{ $f($x($i)) }}" cy="{{ $f($y($v)) }}" r="3.5" fill="#10b981" stroke="#fff" stroke-width="1.5">
            <title>{{ $labels[$i] }}: {{ $v }} ticket selesai</title>
        </circle>
    @endforeach
</svg>
