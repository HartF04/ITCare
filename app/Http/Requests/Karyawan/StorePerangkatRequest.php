<?php

namespace App\Http\Requests\Karyawan;

use App\Enums\JenisPerangkat;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePerangkatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_perangkat' => ['required', 'string', 'max:100'],
            'jenis' => ['required', Rule::enum(JenisPerangkat::class)],
            'kode_aset' => ['nullable', 'string', 'max:50', 'unique:perangkat,kode_aset'],
            'merek' => ['nullable', 'string', 'max:50'],
            'model' => ['nullable', 'string', 'max:50'],
            'nomor_seri' => ['nullable', 'string', 'max:100', 'unique:perangkat,nomor_seri'],
            'lokasi' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_perangkat.required' => 'Nama perangkat wajib diisi.',
            'jenis.required' => 'Jenis perangkat wajib dipilih.',
            'jenis.enum' => 'Jenis perangkat yang dipilih tidak valid.',
            'kode_aset.unique' => 'Kode aset sudah terdaftar.',
            'nomor_seri.unique' => 'Nomor seri sudah terdaftar.',
        ];
    }
}
