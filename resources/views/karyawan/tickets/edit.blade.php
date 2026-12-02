@extends('layouts.app')

@section('title', 'Edit Ticket')

@section('content')
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('karyawan.dashboard') }}" class="text-sm text-indigo-600 hover:underline">&larr; Kembali ke Ticket Saya</a>

        @include('karyawan.tickets._form', [
            'ticket' => $ticket,
            'action' => route('karyawan.tickets.update', $ticket),
            'method' => 'PUT',
            'judulForm' => 'Edit Ticket ' . $ticket->nomor_ticket,
            'subjudul' => 'Ticket hanya dapat diubah selama berstatus Open',
            'tombol' => 'Simpan perubahan',
        ])
    </div>
@endsection
