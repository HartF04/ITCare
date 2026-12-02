<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KomentarTicket extends Model
{
    protected $table = 'komentar_ticket';
    protected $primaryKey = 'id_komentar';
    public $timestamps = false;

    protected $fillable = ['id_ticket', 'id_user', 'isi', 'waktu_komentar'];

    protected function casts(): array
    {
        return ['waktu_komentar' => 'datetime'];
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'id_ticket', 'id_ticket');
    }

    public function penulis(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
