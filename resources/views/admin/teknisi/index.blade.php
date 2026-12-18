@extends('layouts.app')

@section('title', 'Teknisi')

@section('content')
    <x-flash />

    <div>
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Teknisi</h1>
        <p class="mt-1 text-slate-500">Total ticket yang diambil setiap teknisi dan beban kerjanya (batas {{ $batas }} ticket aktif).</p>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="text-sm text-slate-600">Jumlah teknisi</div>
            <div class="mt-1 text-3xl font-bold">{{ $teknisi->count() }}</div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="text-sm text-slate-600">Total ticket diambil</div>
            <div class="mt-1 text-3xl font-bold">{{ $totalDiambil }}</div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="text-sm text-slate-600">Ticket aktif saat ini</div>
            <div class="mt-1 text-3xl font-bold">{{ $totalAktif }}</div>
        </div>
    </div>

    <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-50 text-xs font-medium text-slate-600">
                        <th class="px-4 py-3">Teknisi</th>
                        <th class="px-4 py-3">Ticket aktif</th>
                        <th class="px-4 py-3 text-center">In Progress</th>
                        <th class="px-4 py-3 text-center">Delayed</th>
                        <th class="px-4 py-3 text-center">Resolved</th>
                        <th class="px-4 py-3 text-center">Completed</th>
                        <th class="px-4 py-3 text-center">Cancelled</th>
                        <th class="px-4 py-3 text-center">Total diambil</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($teknisi as $t)
                        @php $warna = $t->penuh ? 'bg-red-500' : ($t->persen >= 60 ? 'bg-amber-500' : 'bg-emerald-500'); @endphp
                        <tr class="border-t border-slate-100 align-middle">
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-900">
                                    {{ $t->user->nama }}
                                    @unless ($t->user->is_aktif)<span class="ml-1 rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-normal text-slate-500">Nonaktif</span>@endunless
                                </div>
                                <div class="text-xs text-slate-500">{{ $t->spesialisasi ?? $t->user->email }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <div class="h-2 w-24 overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-2 rounded-full {{ $warna }}" style="width: {{ $t->persen }}%"></div>
                                    </div>
                                    <span class="text-xs font-semibold {{ $t->penuh ? 'text-red-600' : 'text-slate-700' }}">{{ $t->aktif }} / {{ $t->batas }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center">{{ $t->in_progress }}</td>
                            <td class="px-4 py-3 text-center">{{ $t->delayed }}</td>
                            <td class="px-4 py-3 text-center">{{ $t->resolved }}</td>
                            <td class="px-4 py-3 text-center">{{ $t->completed }}</td>
                            <td class="px-4 py-3 text-center">{{ $t->cancelled }}</td>
                            <td class="px-4 py-3 text-center font-semibold">{{ $t->total }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.teknisi.show', $t->user) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                    <x-icon name="ticket" class="h-4 w-4" /> Lihat ticket
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="px-4 py-10 text-center text-slate-500">Belum ada teknisi terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <p class="mt-3 text-xs text-slate-500">Ticket aktif = In Progress + Delayed. Total diambil mencakup semua status.</p>
@endsection
