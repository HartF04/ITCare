<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penanganan extends Model
{
    protected $table = 'penanganan';
    protected $primaryKey = 'id_penanganan';
    public $timestamps = false;

    protected $fillable = ['id_ticket', 'id_teknisi', 'diagnosis', 'tindakan_perbaikan', 'waktu_catat'];

    protected function casts(): array
    {
        return ['waktu_catat' => 'datetime'];
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'id_ticket', 'id_ticket');
    }

    public function teknisi(): BelongsTo
    {
        return $this->belongsTo(Teknisi::class, 'id_teknisi', 'id_user');
    }
}
