<?php

namespace App\Models;

use App\Enums\StatusTicket;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatTicket extends Model
{
    protected $table = 'riwayat_ticket';
    protected $primaryKey = 'id_riwayat';
    public $timestamps = false;

    protected $fillable = ['id_ticket', 'id_user', 'status_lama', 'status_baru', 'catatan', 'waktu_perubahan'];

    protected function casts(): array
    {
        return [
            'status_lama' => StatusTicket::class,
            'status_baru' => StatusTicket::class,
            'waktu_perubahan' => 'datetime',
        ];
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'id_ticket', 'id_ticket');
    }

    public function pengubah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
