<?php

namespace App\Http\Requests\Karyawan;

use App\Enums\PrioritasTicket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dibatasi oleh middleware EnsureRole pada route
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:150'],
            'id_kategori' => ['required', 'integer', Rule::exists('kategori_masalah', 'id_kategori')],
            'prioritas' => ['required', Rule::enum(PrioritasTicket::class)],
            // Opsional; jika diisi harus milik karyawan yang sedang login.
            'id_perangkat' => [
                'nullable', 'integer',
                Rule::exists('perangkat', 'id_perangkat')
                    ->where('id_karyawan', $this->user()->id_user),
            ],
            'lokasi_gangguan' => ['nullable', 'string', 'max:150'],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'lampiran' => ['nullable', 'array', 'max:3'],
            'lampiran.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' => 'Judul masalah wajib diisi.',
            'judul.max' => 'Judul maksimal 150 karakter.',
            'id_kategori.required' => 'Kategori wajib dipilih.',
            'id_kategori.exists' => 'Kategori yang dipilih tidak valid.',
            'prioritas.required' => 'Prioritas wajib dipilih.',
            'prioritas.enum' => 'Prioritas yang dipilih tidak valid.',
            'id_perangkat.exists' => 'Perangkat yang dipilih tidak valid.',
            'lokasi_gangguan.max' => 'Lokasi gangguan maksimal 150 karakter.',
            'deskripsi.required' => 'Deskripsi gangguan wajib diisi.',
            'deskripsi.max' => 'Deskripsi maksimal 5000 karakter.',
            'lampiran.max' => 'Lampiran maksimal 3 file.',
            'lampiran.*.file' => 'Lampiran gagal diunggah. Pastikan ukuran file tidak melebihi 5 MB.',
            'lampiran.*.mimes' => 'Lampiran harus berformat JPG, PNG, atau PDF.',
            'lampiran.*.max' => 'Ukuran setiap lampiran maksimal 5 MB.',
            'lampiran.*.uploaded' => 'Lampiran gagal diunggah. Pastikan ukuran file tidak melebihi 5 MB.',
        ];
    }
}
