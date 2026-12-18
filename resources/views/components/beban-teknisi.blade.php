@props(['beban'])

@php
    $warna = $beban['penuh'] ? 'bg-red-500' : ($beban['persen'] >= 60 ? 'bg-amber-500' : 'bg-emerald-500');
@endphp

<div class="mt-5 rounded-2xl border p-4 shadow-sm {{ $beban['penuh'] ? 'border-red-200 bg-red-50' : 'border-slate-200 bg-white' }}">
    <div class="flex items-center justify-between text-sm">
        <span class="font-medium">Ticket aktif Anda</span>
        <span class="font-semibold">{{ $beban['aktif'] }} / {{ $beban['batas'] }}</span>
    </div>
    <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100">
        <div class="h-2 rounded-full {{ $warna }}" style="width: {{ $beban['persen'] }}%"></div>
    </div>
    <p class="mt-2 text-xs {{ $beban['penuh'] ? 'font-medium text-red-700' : 'text-slate-500' }}">
        @if ($beban['penuh'])
            Batas tercapai. Selesaikan salah satu ticket aktif (In Progress atau Delayed) sebelum mengambil ticket baru.
        @else
            Anda masih dapat mengambil {{ $beban['sisa'] }} ticket lagi. Ticket aktif = In Progress dan Delayed.
        @endif
    </p>
</div>
