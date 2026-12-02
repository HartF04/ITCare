<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LampiranTicket extends Model
{
    protected $table = 'lampiran_ticket';
    protected $primaryKey = 'id_lampiran';
    public $timestamps = false;

    protected $fillable = [
        'id_ticket', 'id_user', 'nama_file', 'path_file', 'tipe_mime', 'ukuran_byte', 'waktu_unggah',
    ];

    protected function casts(): array
    {
        return ['waktu_unggah' => 'datetime'];
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'id_ticket', 'id_ticket');
    }

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function ukuranKb(): int
    {
        return (int) max(1, round($this->ukuran_byte / 1024));
    }
}
