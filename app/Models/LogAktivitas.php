<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';
    protected $primaryKey = 'id_log';
    public $timestamps = false;

    protected $fillable = [
        'id_user', 'nama_user', 'peran', 'aksi', 'objek', 'objek_id',
        'objek_label', 'deskripsi', 'perubahan', 'ip', 'waktu',
    ];

    protected function casts(): array
    {
        return [
            'perubahan' => 'array',
            'waktu' => 'datetime',
        ];
    }

    public function pelaku(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
