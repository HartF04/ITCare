<?php

namespace App\Console\Commands;

use App\Enums\RoleUser;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class BuatSuperadmin extends Command
{
    protected $signature = 'itcare:buat-admin {--nama= : Nama lengkap} {--email= : Alamat email}';

    protected $description = 'Membuat akun super admin. Password diminta secara interaktif (tidak ditampilkan).';

    public function handle(): int
    {
        $nama = (string) ($this->option('nama') ?: $this->ask('Nama lengkap'));
        $email = (string) ($this->option('email') ?: $this->ask('Email'));
        $password = (string) $this->secret('Password (minimal 8 karakter, kombinasi huruf dan angka)');
        $konfirmasi = (string) $this->secret('Ulangi password');

        $validator = Validator::make([
            'nama' => $nama,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $konfirmasi,
        ], [
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')],
            'password' => ['required', 'string', Password::min(8)->letters()->numbers(), 'confirmed'],
        ], [
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $pesan) {
                $this->error($pesan);
            }

            return self::FAILURE;
        }

        User::create([
            'nama' => $nama,
            'email' => $email,
            'password_hash' => $password, // di-hash otomatis oleh cast 'hashed'
            'role' => RoleUser::Superadmin,
            'is_aktif' => true,
        ]);

        $this->info("Super admin {$email} berhasil dibuat. Anda dapat masuk melalui halaman login.");

        return self::SUCCESS;
    }
}
