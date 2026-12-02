<?php

namespace App\Models;

use App\Observers\CatatLogObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Enums\RoleUser;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[ObservedBy([CatatLogObserver::class])]
class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user';
    public $timestamps = false;

    protected $fillable = ['nama', 'email', 'password_hash', 'role', 'is_aktif'];
    protected $hidden = ['password_hash'];

    protected function casts(): array
    {
        return [
            'role' => RoleUser::class,
            'password_hash' => 'hashed',
            'is_aktif' => 'boolean',
        ];
    }

    /** Kolom password kita bernama password_hash, bukan password. */
    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    /** Nama kolom password, dipakai Laravel saat rehash otomatis. */
    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    /** Tabel users tidak punya kolom remember_token. */
    public function getRememberTokenName(): string
    {
        return '';
    }

    public function isKaryawan(): bool
    {
        return $this->role === RoleUser::Karyawan;
    }

    public function isSuperadmin(): bool
    {
        return $this->role === RoleUser::Superadmin;
    }

    public function isTeknisi(): bool
    {
        return $this->role === RoleUser::Teknisi;
    }

    public function karyawan(): HasOne
    {
        return $this->hasOne(Karyawan::class, 'id_user', 'id_user');
    }

    public function teknisi(): HasOne
    {
        return $this->hasOne(Teknisi::class, 'id_user', 'id_user');
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'id_user', 'id_user');
    }
}
