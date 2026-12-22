# Panduan Publish ITCare

## A. Yang harus benar sebelum online

| Hal | Nilai / tindakan |
|---|---|
| `APP_ENV` | `production` (menyembunyikan kotak "akun contoh" di halaman login) |
| `APP_DEBUG` | `false` (jika `true`, halaman galat membocorkan kode dan isi `.env`) |
| `APP_URL` | alamat https situs Anda |
| `APP_KEY` | buat di server: `php artisan key:generate --force` |
| Database | user khusus (bukan root), password kuat, hak akses hanya ke database ITCare |
| HTTPS | wajib aktif; lalu `SESSION_SECURE_COOKIE=true` |
| Document root | harus mengarah ke folder **`public`**, bukan ke folder project |
| Zona waktu | `Asia/Jakarta` |
| Seeder contoh | **jangan dijalankan** di server. Buat admin dengan `php artisan itcare:buat-admin` |

## B. Langkah di server (VPS atau hosting dengan SSH)

```bash
git clone https://github.com/USERNAME/REPO.git itcare && cd itcare
composer install --no-dev --optimize-autoloader
cp .env.production.example .env        # lalu edit nilai ISI-...
php artisan key:generate --force
php artisan migrate --force            # BUKAN migrate:fresh
php artisan itcare:buat-admin          # membuat super admin (password diketik, tidak tampil)
npm ci && npm run build                # atau build di komputer Anda lalu unggah folder public/build
php artisan optimize                   # cache config, route, view, event
```

Izin folder: `storage` dan `bootstrap/cache` harus bisa ditulis oleh user web server.
Pastikan berkas `public/hot` tidak ada (sisa `npm run dev`), jika ada hapus.

## C. Hosting cPanel (tanpa SSH)

1. Pilih versi PHP sesuai kebutuhan Laravel (minimal 8.3) dan aktifkan ekstensi: `pdo_mysql, mbstring, openssl, fileinfo, tokenizer, xml, ctype, json, gd, dom`.
2. Unggah project ke folder **di luar** `public_html` (misalnya `/home/user/itcare`).
3. Isi `public_html` dengan isi folder `public`, lalu ubah dua jalur di `public_html/index.php` agar menunjuk ke folder project:
   `__DIR__.'/../itcare/vendor/autoload.php'` dan `__DIR__.'/../itcare/bootstrap/app.php'`.
   (Cara lebih rapi: buat subdomain yang document root-nya `itcare/public`.)
4. `vendor/` dan `public/build/` dibuat di komputer lalu diunggah bila server tidak punya Composer/Node.
   Samakan versi PHP lokal dengan server saat menjalankan `composer install`.
5. Atur `upload_max_filesize=6M` dan `post_max_size=20M` (MultiPHP INI Editor).
6. Jalankan `migrate --force` dan `itcare:buat-admin` lewat Terminal cPanel. Jika tidak ada, tanyakan penyedia hosting.

## D. Pembaruan berikutnya

```bash
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear && php artisan optimize
```

## E. Cadangan (backup)

- Database: `mysqldump -u USER -p DATABASE > cadangan-$(date +%F).sql` (jadwalkan harian lewat cron).
- Lampiran ticket: folder `storage/app/private`.
- Simpan salinan di luar server, dan uji pemulihan minimal sekali.

## F. Uji setelah online

- Login super admin, ganti data profil, buat satu karyawan dan satu teknisi.
- Alur: buat ticket dengan lampiran 5 MB, ambil, tunda, selesaikan, konfirmasi, unduh PDF.
- Buka alamat yang tidak ada (harus tampil halaman 404 bahasa Indonesia) dan pastikan halaman galat tidak menampilkan kode.
- Periksa header keamanan di securityheaders.com.
- Jika memakai proxy atau Cloudflare, atur `trustProxies` di `bootstrap/app.php` agar IP pengunjung dan skema https terbaca benar.
