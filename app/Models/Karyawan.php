<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Karyawan extends Model
{
    protected $table = 'karyawan';
    protected $primaryKey = 'id_user';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['id_user', 'nip', 'departemen'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function perangkat(): HasMany
    {
        return $this->hasMany(Perangkat::class, 'id_karyawan', 'id_user');
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'id_karyawan', 'id_user');
    }
}
