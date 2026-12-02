<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DelayTicket extends Model
{
    protected $table = 'delay_ticket';
    protected $primaryKey = 'id_delay';
    public $timestamps = false;

    protected $fillable = [
        'id_ticket', 'id_teknisi', 'id_alasan', 'catatan_alasan',
        'estimasi_dilanjutkan', 'waktu_mulai_delay', 'waktu_selesai_delay',
    ];

    protected function casts(): array
    {
        return [
            'estimasi_dilanjutkan' => 'datetime',
            'waktu_mulai_delay' => 'datetime',
            'waktu_selesai_delay' => 'datetime',
        ];
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'id_ticket', 'id_ticket');
    }

    public function alasan(): BelongsTo
    {
        return $this->belongsTo(AlasanDelay::class, 'id_alasan', 'id_alasan');
    }

    public function teknisi(): BelongsTo
    {
        return $this->belongsTo(Teknisi::class, 'id_teknisi', 'id_user');
    }

    public function isAktif(): bool
    {
        return $this->waktu_selesai_delay === null;
    }

    public function isOverdue(): bool
    {
        return $this->isAktif() && $this->estimasi_dilanjutkan->isPast();
    }

    /** Durasi delay dalam menit (sampai sekarang jika masih aktif). */
    public function durasiMenit(): int
    {
        $akhir = $this->waktu_selesai_delay ?? now();

        return (int) $this->waktu_mulai_delay->diffInMinutes($akhir, true);
    }
}
