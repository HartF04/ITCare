@extends('layouts.app')

@section('title', $judul)

@section('content')
    @if (session('status'))
        <div class="mb-4 rounded-xl bg-emerald-50 px-4 py-2.5 text-sm text-emerald-800">{{ session('status') }}</div>
    @endif
    @if (session('error'))
        <div class="mb-4 rounded-xl bg-red-50 px-4 py-2.5 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">{{ $judul }}</h1>
            <p class="mt-1 text-slate-500">{{ $subjudul }}</p>
        </div>
        @if ($bisaBuat)
            <a href="{{ route('karyawan.tickets.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 hover:bg-indigo-700">
                <x-icon name="ticket" class="h-5 w-5" /> Buat Ticket
            </a>
        @endif
    </div>

    @isset($beban)
        <x-beban-teknisi :beban="$beban" />
    @endisset

    @include('dashboard._tabel')
@endsection
