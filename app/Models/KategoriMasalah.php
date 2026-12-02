<?php

namespace App\Models;

use App\Observers\CatatLogObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[ObservedBy([CatatLogObserver::class])]
class KategoriMasalah extends Model
{
    protected $table = 'kategori_masalah';
    protected $primaryKey = 'id_kategori';
    public $timestamps = false;

    protected $fillable = ['nama_kategori'];

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'id_kategori', 'id_kategori');
    }
}
