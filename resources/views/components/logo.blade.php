{{--
    Logo ITCare. Jika file public/images/logo.svg atau logo.png ada, file itu yang dipakai.
    Jika tidak, ditampilkan logo huruf T sederhana sebagai pengganti.
--}}
@props(['class' => 'h-12 w-12'])

@php
    $berkas = collect(['images/logo.svg', 'images/logo.png'])->first(fn ($f) => file_exists(public_path($f)));
    $gid = 'logo-' . \Illuminate\Support\Str::random(6);
@endphp

@if ($berkas)
    <img src="{{ asset($berkas) }}" alt="Logo ITCare" class="{{ $class }} object-contain">
@else
    <svg class="{{ $class }}" viewBox="0 0 64 64" role="img" aria-label="Logo ITCare">
        <defs>
            <linearGradient id="{{ $gid }}" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#38bdf8"/>
                <stop offset="1" stop-color="#6366f1"/>
            </linearGradient>
        </defs>
        <path d="M6 6h54l-5 14H40v36a3 3 0 0 1-3 3h-9a3 3 0 0 1-3-3V20H1L6 6Z" fill="url(#{{ $gid }})"/>
    </svg>
@endif
