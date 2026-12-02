<?php

namespace App\Models;

use App\Observers\CatatLogObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[ObservedBy([CatatLogObserver::class])]
class AlasanDelay extends Model
{
    protected $table = 'alasan_delay';
    protected $primaryKey = 'id_alasan';
    public $timestamps = false;

    protected $fillable = ['kode', 'nama_alasan', 'aktif'];

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('aktif', true);
    }

    public function delays(): HasMany
    {
        return $this->hasMany(DelayTicket::class, 'id_alasan', 'id_alasan');
    }
}
