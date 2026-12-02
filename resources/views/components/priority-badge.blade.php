@props(['prioritas'])

@php
    $classes = match ($prioritas) {
        \App\Enums\PrioritasTicket::Rendah => 'bg-slate-100 text-slate-600 ring-slate-500/20',
        \App\Enums\PrioritasTicket::Sedang => 'bg-sky-50 text-sky-700 ring-sky-600/20',
        \App\Enums\PrioritasTicket::Tinggi => 'bg-orange-100 text-orange-800 ring-orange-600/20',
        \App\Enums\PrioritasTicket::Kritis => 'bg-red-100 text-red-700 ring-red-600/20',
    };
@endphp

<span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-medium ring-1 ring-inset {{ $classes }}">
    {{ $prioritas->label() }}
</span>
