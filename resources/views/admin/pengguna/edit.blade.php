@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('admin.pengguna.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Kembali ke Pengguna</a>
        <div class="mt-4">
            <x-flash :galat="false" />
            @include('admin.pengguna._form', [
                'pengguna' => $pengguna,
                'action' => route('admin.pengguna.update', $pengguna),
                'method' => 'PUT',
                'judulForm' => 'Edit Pengguna',
                'subjudul' => $pengguna->email,
                'tombol' => 'Simpan perubahan',
            ])
        </div>
    </div>
@endsection
