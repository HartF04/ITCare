@extends('layouts.app')

@section('title', 'Buat Ticket Baru')

@section('content')
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('karyawan.dashboard') }}" class="text-sm text-indigo-600 hover:underline">&larr; Kembali ke Ticket Saya</a>

        @if (session('status'))
            <div class="mt-4 rounded-xl bg-emerald-50 px-4 py-2.5 text-sm text-emerald-800">{{ session('status') }}</div>
        @endif

        @include('karyawan.tickets._form', [
            'ticket' => null,
            'action' => route('karyawan.tickets.store'),
            'method' => 'POST',
            'judulForm' => 'Buat Ticket Baru',
            'subjudul' => 'Laporkan kendala IT yang Anda alami',
            'tombol' => 'Kirim ticket',
        ])
    </div>
@endsection
