@props(['segmen', 'total'])

@php
    $r = 70;
    $keliling = 2 * M_PI * $r;
    $f = fn ($v) => number_format($v, 2, '.', '');
    $geser = 0;
@endphp

<div class="flex flex-wrap items-center justify-center gap-8">
    <svg viewBox="0 0 200 200" class="h-44 w-44 shrink-0" role="img" aria-label="Diagram status ticket">
        <g transform="rotate(-90 100 100)">
            @if ($total === 0)
                <circle cx="100" cy="100" r="{{ $r }}" fill="none" stroke="#e2e8f0" stroke-width="28"/>
            @else
                @foreach ($segmen as $s)
                    @php
                        $panjang = $keliling * $s['nilai'] / $total;
                    @endphp
                    <circle cx="100" cy="100" r="{{ $r }}" fill="none" stroke="{{ $s['warna'] }}" stroke-width="28"
                            stroke-dasharray="{{ $f($panjang) }} {{ $f($keliling - $panjang) }}"
                            stroke-dashoffset="{{ $f(-$geser) }}">
                        <title>{{ $s['label'] }}: {{ $s['nilai'] }}</title>
                    </circle>
                    @php $geser += $panjang; @endphp
                @endforeach
            @endif
        </g>
        <text x="100" y="100" text-anchor="middle" font-size="30" font-weight="700" fill="#0f172a">{{ $total }}</text>
        <text x="100" y="120" text-anchor="middle" font-size="13" fill="#64748b">Total</text>
    </svg>

    <ul class="space-y-2.5 text-sm">
        @forelse ($segmen as $s)
            <li class="flex items-center gap-3">
                <span class="h-3 w-3 shrink-0 rounded-full" style="background-color: {{ $s['warna'] }}"></span>
                <span class="w-24 text-slate-700">{{ $s['label'] }}</span>
                <span class="w-6 text-right font-medium">{{ $s['nilai'] }}</span>
                <span class="w-14 text-right text-slate-500">{{ number_format($s['nilai'] / $total * 100, 1, '.', '') }}%</span>
            </li>
        @empty
            <li class="text-slate-500">Belum ada ticket.</li>
        @endforelse
    </ul>
</div>
