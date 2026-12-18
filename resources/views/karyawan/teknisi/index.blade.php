@extends('layouts.app')

@section('title', 'Teknisi')

@section('content')
    <div class="mx-auto max-w-5xl">
        <x-flash />

        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Teknisi</h1>
        <p class="mt-1 text-slate-500">
            Lihat ticket yang sedang dan sudah diambil setiap teknisi. Satu teknisi maksimal memegang {{ $batas }} ticket aktif.
        </p>

        <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @forelse ($teknisi as $t)
                @php $warna = $t->penuh ? 'bg-red-500' : ($t->persen >= 60 ? 'bg-amber-500' : 'bg-emerald-500'); @endphp
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start gap-3">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#0b2a6b] text-base font-semibold text-white">
                            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($t->user->nama, 0, 1)) }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <div class="truncate font-semibold text-slate-900">{{ $t->user->nama }}</div>
                            <div class="truncate text-xs text-slate-500">{{ $t->spesialisasi ?? 'Teknisi IT' }}</div>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-xs font-medium {{ $t->penuh ? 'bg-red-50 text-red-700' : 'bg-emerald-50 text-emerald-700' }}">
                            {{ $t->penuh ? 'Penuh' : 'Tersedia' }}
                        </span>
                    </div>

                    <div class="mt-4">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-600">Ticket aktif</span>
                            <span class="font-semibold">{{ $t->aktif }} / {{ $t->batas }}</span>
                        </div>
                        <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-2 rounded-full {{ $warna }}" style="width: {{ $t->persen }}%"></div>
                        </div>
                    </div>

                    <dl class="mt-4 grid grid-cols-3 gap-2 text-center text-xs">
                        <div class="rounded-xl bg-slate-50 px-2 py-2">
                            <dt class="text-slate-500">Total diambil</dt>
                            <dd class="mt-0.5 text-lg font-semibold text-slate-900">{{ $t->total }}</dd>
                        </div>
                        <div class="rounded-xl bg-slate-50 px-2 py-2">
                            <dt class="text-slate-500">Ditunda</dt>
                            <dd class="mt-0.5 text-lg font-semibold text-amber-600">{{ $t->delayed }}</dd>
                        </div>
                        <div class="rounded-xl bg-slate-50 px-2 py-2">
                            <dt class="text-slate-500">Selesai</dt>
                            <dd class="mt-0.5 text-lg font-semibold text-emerald-600">{{ $t->completed }}</dd>
                        </div>
                    </dl>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-10 text-center text-sm text-slate-500 sm:col-span-2 xl:col-span-3">
                    Belum ada teknisi terdaftar.
                </div>
            @endforelse
        </div>

        <p class="mt-4 text-xs text-slate-500">
            Ticket aktif adalah ticket berstatus In Progress dan Delayed. Total diambil mencakup seluruh ticket yang pernah diambil teknisi tersebut.
        </p>
    </div>
@endsection
