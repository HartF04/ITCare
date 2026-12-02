<?php

namespace App\Models;

use App\Observers\CatatLogObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Enums\JenisPerangkat;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[ObservedBy([CatatLogObserver::class])]
class Perangkat extends Model
{
    protected $table = 'perangkat';
    protected $primaryKey = 'id_perangkat';
    public $timestamps = false;

    protected $fillable = [
        'id_karyawan', 'nama_perangkat', 'jenis', 'kode_aset', 'merek', 'model', 'nomor_seri', 'lokasi',
    ];

    protected function casts(): array
    {
        return ['jenis' => JenisPerangkat::class];
    }

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan', 'id_user');
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'id_perangkat', 'id_perangkat');
    }
}
