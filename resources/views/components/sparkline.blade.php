@props(['data', 'warna' => '#3b82f6', 'id'])

@php
    $lebar = 140;
    $tinggi = 48;
    $n = max(1, count($data));
    $maks = max(1, max($data));
    $f = fn ($v) => number_format($v, 1, '.', '');
    $x = fn ($i) => $n > 1 ? $lebar * $i / ($n - 1) : 0;
    $y = fn ($v) => ($tinggi - 6) - ($tinggi - 14) * ($v / $maks);

    $titik = [];
    foreach (array_values($data) as $i => $v) {
        $titik[] = ($i === 0 ? 'M' : 'L') . $f($x($i)) . ' ' . $f($y($v));
    }
    $garis = implode(' ', $titik);
    $area = $garis . ' L' . $f($lebar) . ' ' . $f($tinggi) . ' L0 ' . $f($tinggi) . ' Z';
@endphp

<svg viewBox="0 0 {{ $lebar }} {{ $tinggi }}" class="h-12 w-full" preserveAspectRatio="none" aria-hidden="true">
    <defs>
        <linearGradient id="spark-{{ $id }}" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="{{ $warna }}" stop-opacity="0.28"/>
            <stop offset="1" stop-color="{{ $warna }}" stop-opacity="0"/>
        </linearGradient>
    </defs>
    <path d="{{ $area }}" fill="url(#spark-{{ $id }})"/>
    <path d="{{ $garis }}" fill="none" stroke="{{ $warna }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/>
</svg>
