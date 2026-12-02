<?php

namespace App\Services;

use App\Enums\StatusTicket;
use App\Models\Ticket;
use App\Models\User;
use App\Support\Tanggal;
use Dompdf\Dompdf;
use Dompdf\Options;
use RuntimeException;
use Illuminate\Support\Str;

/**
 * Berita acara penanganan ticket dalam bentuk PDF (dengan kolom tanda tangan teknisi dan pelapor).
 * PDF dibuat dari tampilan resources/views/pdf/berita-acara.blade.php memakai dompdf.
 */
class LaporanTicketService
{
    /** @return array<string, mixed> */
    public function data(Ticket $ticket, User $pencetak): array
    {
        $ticket->load([
            'karyawan.user',
            'kategori',
            'perangkat',
            'teknisi.user',
            'lampiran',
            'penanganan' => fn ($q) => $q->with('teknisi.user')->orderBy('waktu_catat')->orderBy('id_penanganan'),
            'delays' => fn ($q) => $q->with(['teknisi.user', 'alasan'])->orderBy('id_delay'),
            'riwayat' => fn ($q) => $q->with('pengubah')->orderBy('waktu_perubahan')->orderBy('id_riwayat'),
        ]);

        // Pembatalan: ambil alasan dan siapa yang membatalkan (bisa teknisi yang belum mengambil ticket).
        $batal = $ticket->riwayat->filter(fn ($r) => $r->status_baru === StatusTicket::Cancelled)->last();
        $alasanBatal = $batal?->catatan ? Str::after($batal->catatan, 'Dibatalkan: ') : null;

        $teknisiNama = $ticket->teknisi?->user?->nama ?? $batal?->pengubah?->nama;

        $hasil = match ($ticket->status) {
            StatusTicket::Completed => [
                'judul' => 'BERHASIL',
                'uraian' => 'Gangguan telah diperbaiki dan hasil perbaikan dikonfirmasi oleh pelapor'
                    . ($ticket->tanggal_selesai ? ' pada ' . Tanggal::pendek($ticket->tanggal_selesai) : '') . '.',
                'latar' => '#ecfdf5', 'garis' => '#10b981', 'teks' => '#065f46',
            ],
            StatusTicket::Resolved => [
                'judul' => 'SELESAI DIPERBAIKI - MENUNGGU KONFIRMASI PELAPOR',
                'uraian' => 'Teknisi menyatakan gangguan telah diperbaiki. Tanda tangan pelapor pada dokumen ini menjadi tanda bahwa hasil perbaikan telah diterima.',
                'latar' => '#fffbeb', 'garis' => '#f59e0b', 'teks' => '#92400e',
            ],
            default => [
                'judul' => 'TIDAK BERHASIL / DIBATALKAN',
                'uraian' => 'Penanganan tidak dilanjutkan.' . ($alasanBatal ? ' Alasan: ' . $alasanBatal : ''),
                'latar' => '#fef2f2', 'garis' => '#ef4444', 'teks' => '#991b1b',
            ],
        };

        return [
            'ticket' => $ticket,
            'hasil' => $hasil,
            'teknisiNama' => $teknisiNama,
            'teknisiSpesialisasi' => $ticket->teknisi?->spesialisasi,
            'pencetak' => $pencetak,
            'tanggalCetak' => Tanggal::pendek(now()),
            'perusahaan' => 'PT Thredio Engineering',
            'logo' => $this->logoDataUri(),
        ];
    }

    public function html(Ticket $ticket, User $pencetak): string
    {
        return view('pdf.berita-acara', $this->data($ticket, $pencetak))->render();
    }

    /** Isi file PDF. */
    public function pdf(Ticket $ticket, User $pencetak): string
    {
        if (! class_exists(Dompdf::class)) {
            throw new RuntimeException('Pustaka PDF belum terpasang. Jalankan perintah: composer require dompdf/dompdf');
        }

        $opsi = new Options();
        $opsi->set('defaultFont', 'DejaVu Sans');
        $opsi->set('isRemoteEnabled', false);

        $dompdf = new Dompdf($opsi);
        $dompdf->loadHtml($this->html($ticket, $pencetak), 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }

    /** Logo PNG (public/images/logo.png) disematkan langsung agar tidak bergantung pada akses berkas. */
    private function logoDataUri(): ?string
    {
        $berkas = public_path('images/logo.png');

        return is_file($berkas)
            ? 'data:image/png;base64,' . base64_encode((string) file_get_contents($berkas))
            : null;
    }
}
