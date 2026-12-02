@extends('layouts.app')

@section('title', 'Edit Perangkat')

@section('content')
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('admin.perangkat.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Kembali ke Perangkat</a>
        <div class="mt-4">
            <x-flash :galat="false" />
            @include('admin.perangkat._form', [
                'perangkat' => $perangkat,
                'action' => route('admin.perangkat.update', $perangkat),
                'method' => 'PUT',
                'judulForm' => 'Edit Perangkat',
                'subjudul' => $perangkat->nama_perangkat,
                'tombol' => 'Simpan perubahan',
            ])
        </div>
    </div>
@endsection
