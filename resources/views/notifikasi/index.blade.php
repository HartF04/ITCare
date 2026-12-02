@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold">Notifikasi</h1>
                <p class="text-sm text-slate-500">Perubahan status dan kabar terbaru tentang ticket Anda.</p>
            </div>
            @if ($notifikasi->contains(fn ($n) => ! $n->sudah_dibaca))
                <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
                    @csrf
                    <button type="submit" class="rounded-full border border-slate-300 px-4 py-1.5 text-sm text-slate-700 hover:bg-slate-100">Tandai semua dibaca</button>
                </form>
            @endif
        </div>

        <div class="mt-5 space-y-2">
            @forelse ($notifikasi as $item)
                <a href="{{ route('notifikasi.buka', $item) }}"
                   class="flex items-start gap-3 rounded-xl border px-4 py-3 text-sm hover:bg-slate-50 {{ $item->sudah_dibaca ? 'border-slate-200 bg-white text-slate-600' : 'border-indigo-200 bg-indigo-50/60 font-medium text-slate-900' }}">
                    <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $item->sudah_dibaca ? 'bg-slate-300' : 'bg-indigo-500' }}"></span>
                    <span class="min-w-0 flex-1">
                        <span class="block">{{ $item->pesan }}</span>
                        <span class="mt-0.5 block text-xs font-normal text-slate-500">{{ \App\Support\Tanggal::pendek($item->waktu_kirim) }}</span>
                    </span>
                </a>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-10 text-center text-sm text-slate-500">
                    Belum ada notifikasi.
                </div>
            @endforelse
        </div>
    </div>
@endsection
