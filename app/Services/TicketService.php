<?php

namespace App\Services;

use App\Enums\StatusTicket;
use App\Exceptions\TicketTidakDapatDiubahException;
use App\Models\LampiranTicket;
use App\Models\RiwayatTicket;
use App\Models\Ticket;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class TicketService
{
    /**
     * US1: membuat ticket baru berstatus Open, lengkap dengan nomor ticket,
     * baris pertama riwayat (K7), dan lampiran, dalam satu transaksi.
     *
     * @param  array{judul: string, deskripsi: string, id_kategori: int|string, prioritas: string, id_perangkat?: int|string|null, lokasi_gangguan?: string|null}  $data
     * @param  array<int, UploadedFile>  $lampiran
     */
    public function buat(User $pelapor, array $data, array $lampiran = []): Ticket
    {
        $maksimalPercobaan = 5;

        for ($percobaan = 1; $percobaan <= $maksimalPercobaan; $percobaan++) {
            $fileTersimpan = [];

            try {
                return DB::transaction(function () use ($pelapor, $data, $lampiran, &$fileTersimpan) {
                    $sekarang = now();

                    $ticket = Ticket::create([
                        'nomor_ticket' => $this->nomorBerikutnya($sekarang),
                        'judul' => $data['judul'],
                        'deskripsi' => $data['deskripsi'],
                        'status' => StatusTicket::Open,
                        'prioritas' => $data['prioritas'],
                        'id_karyawan' => $pelapor->id_user,
                        'id_kategori' => $data['id_kategori'],
                        'id_perangkat' => $data['id_perangkat'] ?? null,
                        'lokasi_gangguan' => $data['lokasi_gangguan'] ?? null,
                        'tanggal_dibuat' => $sekarang,
                    ]);

                    RiwayatTicket::create([
                        'id_ticket' => $ticket->id_ticket,
                        'id_user' => $pelapor->id_user,
                        'status_lama' => null,
                        'status_baru' => StatusTicket::Open,
                        'catatan' => 'Ticket dibuat',
                        'waktu_perubahan' => $sekarang,
                    ]);

                    foreach ($lampiran as $file) {
                        $path = $file->store("lampiran/{$ticket->id_ticket}", 'local');
                        $fileTersimpan[] = $path;

                        LampiranTicket::create([
                            'id_ticket' => $ticket->id_ticket,
                            'id_user' => $pelapor->id_user,
                            'nama_file' => mb_substr($file->getClientOriginalName(), 0, 255),
                            'path_file' => $path,
                            'tipe_mime' => $file->getMimeType() ?? 'application/octet-stream',
                            'ukuran_byte' => $file->getSize(),
                            'waktu_unggah' => $sekarang,
                        ]);
                    }

                    return $ticket;
                });
            } catch (UniqueConstraintViolationException $e) {
                // Dua ticket dibuat bersamaan dan mendapat nomor yang sama: coba lagi.
                Storage::disk('local')->delete($fileTersimpan);

                if ($percobaan === $maksimalPercobaan) {
                    throw $e;
                }
            } catch (Throwable $e) {
                // Transaksi dibatalkan; hapus file yang sempat tersimpan agar tidak yatim.
                Storage::disk('local')->delete($fileTersimpan);

                throw $e;
            }
        }

        throw new RuntimeException('Gagal membuat nomor ticket.');
    }

    /**
     * Pelapor mengubah ticket miliknya. Hanya boleh saat status masih Open.
     * Status dikunci ulang di dalam transaksi agar aman bila teknisi baru saja mengambil ticket.
     *
     * @param  array<int, UploadedFile>  $lampiranBaru
     * @param  array<int, int|string>  $hapusIds  id lampiran yang akan dihapus
     */
    public function perbarui(Ticket $ticket, User $pengguna, array $data, array $lampiranBaru = [], array $hapusIds = []): Ticket
    {
        $fileBaru = [];
        $fileLama = [];

        try {
            $hasil = DB::transaction(function () use ($ticket, $pengguna, $data, $lampiranBaru, $hapusIds, &$fileBaru, &$fileLama) {
                $terkunci = $this->kunciTicketOpen($ticket, $pengguna);
                $sekarang = now();

                $terkunci->update([
                    'judul' => $data['judul'],
                    'deskripsi' => $data['deskripsi'],
                    'id_kategori' => $data['id_kategori'],
                    'prioritas' => $data['prioritas'],
                    'id_perangkat' => $data['id_perangkat'] ?? null,
                    'lokasi_gangguan' => $data['lokasi_gangguan'] ?? null,
                ]);

                $hapusIds = array_map('intval', $hapusIds);
                if ($hapusIds !== []) {
                    $lama = LampiranTicket::where('id_ticket', $terkunci->id_ticket)
                        ->whereIn('id_lampiran', $hapusIds)
                        ->get();

                    foreach ($lama as $item) {
                        $fileLama[] = $item->path_file;
                        $item->delete();
                    }
                }

                foreach ($lampiranBaru as $file) {
                    $path = $file->store("lampiran/{$terkunci->id_ticket}", 'local');
                    $fileBaru[] = $path;

                    LampiranTicket::create([
                        'id_ticket' => $terkunci->id_ticket,
                        'id_user' => $pengguna->id_user,
                        'nama_file' => mb_substr($file->getClientOriginalName(), 0, 255),
                        'path_file' => $path,
                        'tipe_mime' => $file->getMimeType() ?? 'application/octet-stream',
                        'ukuran_byte' => $file->getSize(),
                        'waktu_unggah' => $sekarang,
                    ]);
                }

                RiwayatTicket::create([
                    'id_ticket' => $terkunci->id_ticket,
                    'id_user' => $pengguna->id_user,
                    'status_lama' => StatusTicket::Open,
                    'status_baru' => StatusTicket::Open,
                    'catatan' => 'Ticket diperbarui oleh pelapor',
                    'waktu_perubahan' => $sekarang,
                ]);

                return $terkunci;
            });
        } catch (Throwable $e) {
            Storage::disk('local')->delete($fileBaru);

            throw $e;
        }

        Storage::disk('local')->delete($fileLama);

        return $hasil;
    }

    /**
     * Pelapor menghapus ticket miliknya. Hanya boleh saat status masih Open
     * dan belum ada catatan penanganan atau delay.
     */
    public function hapus(Ticket $ticket, User $pengguna): void
    {
        $idTicket = $ticket->getKey();
        $paths = [];

        DB::transaction(function () use ($ticket, $pengguna, &$paths) {
            $terkunci = $this->kunciTicketOpen($ticket, $pengguna);

            if ($terkunci->penanganan()->exists() || $terkunci->delays()->exists()) {
                throw new TicketTidakDapatDiubahException('Ticket ini sudah memiliki catatan penanganan dan tidak dapat dihapus.');
            }

            $paths = $terkunci->lampiran()->pluck('path_file')->all();

            $terkunci->lampiran()->delete();
            $terkunci->riwayat()->delete();
            $terkunci->delete(); // notifikasi terkait otomatis kehilangan id_ticket (SET NULL)
        });

        Storage::disk('local')->delete($paths);
        Storage::disk('local')->deleteDirectory("lampiran/{$idTicket}");
    }

    /** Mengunci baris ticket dan memastikan masih Open serta milik pengguna. */
    private function kunciTicketOpen(Ticket $ticket, User $pengguna): Ticket
    {
        $terkunci = Ticket::whereKey($ticket->getKey())->lockForUpdate()->first();

        if (! $terkunci || (int) $terkunci->id_karyawan !== (int) $pengguna->id_user) {
            throw new TicketTidakDapatDiubahException('Ticket tidak ditemukan.');
        }

        if ($terkunci->status !== StatusTicket::Open) {
            throw new TicketTidakDapatDiubahException('Ticket ini sudah diproses teknisi dan tidak dapat diubah atau dihapus.');
        }

        return $terkunci;
    }

    /** Format: ITC-YYYYMMDD-NNN, urutan dimulai ulang setiap hari. */
    private function nomorBerikutnya(CarbonInterface $waktu): string
    {
        $prefix = 'ITC-' . $waktu->format('Ymd') . '-';

        $terakhir = Ticket::where('nomor_ticket', 'like', $prefix . '%')
            ->orderByRaw('LENGTH(nomor_ticket) DESC')
            ->orderByDesc('nomor_ticket')
            ->value('nomor_ticket');

        $urutan = $terakhir ? ((int) substr($terakhir, strlen($prefix))) + 1 : 1;

        return $prefix . str_pad((string) $urutan, 3, '0', STR_PAD_LEFT);
    }
}
