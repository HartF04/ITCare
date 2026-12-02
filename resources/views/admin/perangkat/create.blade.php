@extends('layouts.app')

@section('title', 'Tambah Perangkat')

@section('content')
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('admin.perangkat.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Kembali ke Perangkat</a>
        <div class="mt-4">
            <x-flash :galat="false" />
            @include('admin.perangkat._form', [
                'perangkat' => null,
                'action' => route('admin.perangkat.store'),
                'method' => 'POST',
                'judulForm' => 'Tambah Perangkat',
                'subjudul' => 'Daftarkan perangkat dan tentukan pemiliknya.',
                'tombol' => 'Simpan perangkat',
            ])
        </div>
    </div>
@endsection
