<?php

namespace Database\Seeders;

use App\Enums\RoleUser;
use App\Models\User;
use Illuminate\Database\Seeder;

class SuperadminSeeder extends Seeder
{
    /**
     * Membuat akun superadmin awal bila belum ada (aman dijalankan berulang kali).
     * Jalankan: php artisan db:seed --class=SuperadminSeeder
     * Segera ganti password setelah masuk pertama kali.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->error('Seeder ini berisi akun contoh berpassword lemah dan tidak boleh dijalankan di produksi.');
            $this->command?->line('Buat super admin dengan: php artisan itcare:buat-admin');

            return;
        }

        User::firstOrCreate(
            ['email' => 'admin@itcare.test'],
            [
                'nama' => 'Super Admin',
                'password_hash' => 'password',
                'role' => RoleUser::Superadmin,
                'is_aktif' => true,
            ]
        );
    }
}
