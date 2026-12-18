<?php

namespace App\Models;

use App\Observers\CatatLogObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Enums\PrioritasTicket;
use App\Enums\StatusTicket;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[ObservedBy([CatatLogObserver::class])]
class Ticket extends Model
{
    protected $table = 'tickets';
    protected $primaryKey = 'id_ticket';
    public $timestamps = false;

    protected $fillable = [
        'nomor_ticket', 'judul', 'deskripsi', 'status', 'prioritas', 'lokasi_gangguan',
        'id_karyawan', 'id_teknisi', 'diambil_pada', 'estimasi_durasi_menit', 'id_kategori', 'id_perangkat',
        'tanggal_dibuat', 'tanggal_selesai',
    ];

    protected function casts(): array
    {
        return [
            'status' => StatusTicket::class,
            'prioritas' => PrioritasTicket::class,
            'diambil_pada' => 'datetime',
            'tanggal_dibuat' => 'datetime',
            'tanggal_selesai' => 'datetime',
        ];
    }

    /** Tenggat pengerjaan = waktu diambil + estimasi durasi (null bila belum diisi). */
    public function tenggat(): ?\Carbon\CarbonInterface
    {
        if (! $this->diambil_pada || ! $this->estimasi_durasi_menit) {
            return null;
        }

        return $this->diambil_pada->copy()->addMinutes((int) $this->estimasi_durasi_menit);
    }

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan', 'id_user');
    }

    public function teknisi(): BelongsTo
    {
        return $this->belongsTo(Teknisi::class, 'id_teknisi', 'id_user');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriMasalah::class, 'id_kategori', 'id_kategori');
    }

    public function perangkat(): BelongsTo
    {
        return $this->belongsTo(Perangkat::class, 'id_perangkat', 'id_perangkat');
    }

    public function komentar(): HasMany
    {
        return $this->hasMany(KomentarTicket::class, 'id_ticket', 'id_ticket');
    }

    public function lampiran(): HasMany
    {
        return $this->hasMany(LampiranTicket::class, 'id_ticket', 'id_ticket');
    }

    public function penanganan(): HasMany
    {
        return $this->hasMany(Penanganan::class, 'id_ticket', 'id_ticket');
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatTicket::class, 'id_ticket', 'id_ticket');
    }

    public function delays(): HasMany
    {
        return $this->hasMany(DelayTicket::class, 'id_ticket', 'id_ticket');
    }

    /** Delay yang sedang berjalan (waktu_selesai_delay masih kosong). */
    public function delayAktif(): HasOne
    {
        return $this->hasOne(DelayTicket::class, 'id_ticket', 'id_ticket')
            ->ofMany(['id_delay' => 'max'], function ($query) {
                $query->whereNull('waktu_selesai_delay');
            });
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'id_ticket', 'id_ticket');
    }
}
