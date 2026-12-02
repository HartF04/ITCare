@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('admin.pengguna.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Kembali ke Pengguna</a>
        <div class="mt-4">
            <x-flash :galat="false" />
            @include('admin.pengguna._form', [
                'pengguna' => null,
                'action' => route('admin.pengguna.store'),
                'method' => 'POST',
                'judulForm' => 'Tambah Pengguna',
                'subjudul' => 'Buat akun baru untuk karyawan, teknisi, atau super admin.',
                'tombol' => 'Simpan pengguna',
            ])
        </div>
    </div>
@endsection
