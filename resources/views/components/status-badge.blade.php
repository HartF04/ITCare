@props(['status'])

@php
    $classes = match ($status) {
        \App\Enums\StatusTicket::Open => 'bg-sky-100 text-sky-800 ring-sky-600/20',
        \App\Enums\StatusTicket::InProgress => 'bg-indigo-100 text-indigo-800 ring-indigo-600/20',
        \App\Enums\StatusTicket::Delayed => 'bg-amber-100 text-amber-800 ring-amber-600/20',
        \App\Enums\StatusTicket::Resolved => 'bg-emerald-100 text-emerald-800 ring-emerald-600/20',
        \App\Enums\StatusTicket::Completed => 'bg-teal-100 text-teal-800 ring-teal-600/20',
        \App\Enums\StatusTicket::Cancelled => 'bg-slate-100 text-slate-600 ring-slate-500/20',
    };
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $classes }}">
    {{ $status->label() }}
</span>
