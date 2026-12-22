<?php

use App\Http\Controllers\Admin\AlasanDelayController as AdminAlasanDelayController;
use App\Http\Controllers\Admin\DaftarTicketController as AdminDaftarTicketController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\LogController as AdminLogController;
use App\Http\Controllers\Admin\PenggunaController as AdminPenggunaController;
use App\Http\Controllers\Admin\PerangkatController as AdminPerangkatController;
use App\Http\Controllers\Admin\TeknisiController as AdminTeknisiController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KomentarController;
use App\Http\Controllers\Karyawan\DaftarTicketController as KaryawanDaftarTicketController;
use App\Http\Controllers\Karyawan\DashboardController as KaryawanDashboardController;
use App\Http\Controllers\Karyawan\PerangkatController as KaryawanPerangkatController;
use App\Http\Controllers\Karyawan\TeknisiController as KaryawanTeknisiController;
use App\Http\Controllers\Karyawan\TicketAksiController as KaryawanTicketAksiController;
use App\Http\Controllers\Karyawan\TicketController as KaryawanTicketController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\Teknisi\DaftarTicketController as TeknisiDaftarTicketController;
use App\Http\Controllers\Teknisi\DashboardController as TeknisiDashboardController;
use App\Http\Controllers\Teknisi\LaporanTicketController;
use App\Http\Controllers\Teknisi\TicketAksiController as TeknisiTicketAksiController;
use App\Http\Controllers\TicketController;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware(['guest', SecurityHeaders::class])->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::middleware(['auth', 'throttle:120,1', SecurityHeaders::class])->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Akun: profil dan password
    Route::get('/akun', [AkunController::class, 'index'])->name('akun.index');
    Route::put('/akun/profil', [AkunController::class, 'perbaruiProfil'])->name('akun.profil');
    Route::put('/akun/password', [AkunController::class, 'perbaruiPassword'])->name('akun.password');

    // Notifikasi (K8)
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
    Route::get('/notifikasi/{notifikasi}', [NotifikasiController::class, 'buka'])->name('notifikasi.buka');

    // Detail ticket: dibatasi oleh TicketPolicy (karyawan hanya miliknya, teknisi semua).
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/komentar', [KomentarController::class, 'store'])->name('tickets.komentar');
    // Laporan PDF (berita acara): teknisi dan superadmin, diatur oleh TicketPolicy
    Route::get('/tickets/{ticket}/laporan', LaporanTicketController::class)->name('tickets.laporan');
    Route::get('/tickets/{ticket}/lampiran/{lampiran}', [TicketController::class, 'lampiran'])->name('tickets.lampiran');

    Route::middleware(EnsureRole::class . ':karyawan')
        ->prefix('karyawan')->name('karyawan.')
        ->group(function () {
            Route::get('/dashboard', KaryawanDashboardController::class)->name('dashboard');

            Route::get('/tickets', KaryawanDaftarTicketController::class)->name('tickets.index');
            Route::get('/teknisi', KaryawanTeknisiController::class)->name('teknisi.index');
            Route::get('/tickets/create', [KaryawanTicketController::class, 'create'])->name('tickets.create');
            Route::post('/tickets', [KaryawanTicketController::class, 'store'])->name('tickets.store');
            Route::get('/tickets/{ticket}/edit', [KaryawanTicketController::class, 'edit'])->name('tickets.edit');
            Route::put('/tickets/{ticket}', [KaryawanTicketController::class, 'update'])->name('tickets.update');
            Route::delete('/tickets/{ticket}', [KaryawanTicketController::class, 'destroy'])->name('tickets.destroy');

            // Konfirmasi atau tolak hasil perbaikan (A3 dan A6)
            Route::post('/tickets/{ticket}/konfirmasi', [KaryawanTicketAksiController::class, 'konfirmasi'])->name('tickets.konfirmasi');
            Route::post('/tickets/{ticket}/tolak', [KaryawanTicketAksiController::class, 'tolak'])->name('tickets.tolak');

            Route::get('/perangkat/create', [KaryawanPerangkatController::class, 'create'])->name('perangkat.create');
            Route::post('/perangkat', [KaryawanPerangkatController::class, 'store'])->name('perangkat.store');
        });

    Route::middleware(EnsureRole::class . ':teknisi')
        ->prefix('teknisi')->name('teknisi.')
        ->group(function () {
            Route::get('/dashboard', TeknisiDashboardController::class)->name('dashboard');
            Route::get('/ticket-masuk', [TeknisiDaftarTicketController::class, 'masuk'])->name('tickets.masuk');
            Route::get('/ticket-saya', [TeknisiDaftarTicketController::class, 'saya'])->name('tickets.saya');

            // Penanganan ticket (US3, US4)
            Route::post('/tickets/{ticket}/ambil', [TeknisiTicketAksiController::class, 'ambil'])->name('tickets.ambil');
            Route::post('/tickets/{ticket}/penanganan', [TeknisiTicketAksiController::class, 'penanganan'])->name('tickets.penanganan');
            Route::post('/tickets/{ticket}/tunda', [TeknisiTicketAksiController::class, 'tunda'])->name('tickets.tunda');
            Route::post('/tickets/{ticket}/lanjutkan', [TeknisiTicketAksiController::class, 'lanjutkan'])->name('tickets.lanjutkan');
            Route::post('/tickets/{ticket}/selesai', [TeknisiTicketAksiController::class, 'selesai'])->name('tickets.selesai');
            Route::post('/tickets/{ticket}/batalkan', [TeknisiTicketAksiController::class, 'batalkan'])->name('tickets.batalkan');
        });
    // ================= SUPERADMIN =================
    Route::middleware(EnsureRole::class . ':superadmin')
        ->prefix('admin')->name('admin.')
        ->group(function () {
            Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
            Route::get('/ticket', AdminDaftarTicketController::class)->name('tickets.index');

            Route::get('/pengguna', [AdminPenggunaController::class, 'index'])->name('pengguna.index');
            Route::get('/pengguna/buat', [AdminPenggunaController::class, 'create'])->name('pengguna.create');
            Route::post('/pengguna', [AdminPenggunaController::class, 'store'])->name('pengguna.store');
            Route::get('/pengguna/{pengguna}/edit', [AdminPenggunaController::class, 'edit'])->name('pengguna.edit');
            Route::put('/pengguna/{pengguna}', [AdminPenggunaController::class, 'update'])->name('pengguna.update');
            Route::post('/pengguna/{pengguna}/aktif', [AdminPenggunaController::class, 'toggleAktif'])->name('pengguna.aktif');
            Route::delete('/pengguna/{pengguna}', [AdminPenggunaController::class, 'destroy'])->name('pengguna.destroy');

            Route::get('/perangkat', [AdminPerangkatController::class, 'index'])->name('perangkat.index');
            Route::get('/perangkat/buat', [AdminPerangkatController::class, 'create'])->name('perangkat.create');
            Route::post('/perangkat', [AdminPerangkatController::class, 'store'])->name('perangkat.store');
            Route::get('/perangkat/{perangkat}/edit', [AdminPerangkatController::class, 'edit'])->name('perangkat.edit');
            Route::put('/perangkat/{perangkat}', [AdminPerangkatController::class, 'update'])->name('perangkat.update');
            Route::delete('/perangkat/{perangkat}', [AdminPerangkatController::class, 'destroy'])->name('perangkat.destroy');

            Route::get('/kategori', [AdminKategoriController::class, 'index'])->name('kategori.index');
            Route::post('/kategori', [AdminKategoriController::class, 'store'])->name('kategori.store');
            Route::put('/kategori/{kategori}', [AdminKategoriController::class, 'update'])->name('kategori.update');
            Route::delete('/kategori/{kategori}', [AdminKategoriController::class, 'destroy'])->name('kategori.destroy');

            Route::get('/alasan-delay', [AdminAlasanDelayController::class, 'index'])->name('alasan.index');
            Route::post('/alasan-delay', [AdminAlasanDelayController::class, 'store'])->name('alasan.store');
            Route::put('/alasan-delay/{alasan}', [AdminAlasanDelayController::class, 'update'])->name('alasan.update');
            Route::post('/alasan-delay/{alasan}/aktif', [AdminAlasanDelayController::class, 'toggle'])->name('alasan.toggle');
            Route::delete('/alasan-delay/{alasan}', [AdminAlasanDelayController::class, 'destroy'])->name('alasan.destroy');

            Route::get('/teknisi', [AdminTeknisiController::class, 'index'])->name('teknisi.index');
            Route::get('/teknisi/{teknisi}', [AdminTeknisiController::class, 'show'])->name('teknisi.show');

            Route::get('/log', [AdminLogController::class, 'index'])->name('log.index');
            Route::get('/log/ekspor', [AdminLogController::class, 'ekspor'])->name('log.ekspor');
        });
});
