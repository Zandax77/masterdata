# Deploy ke Hostinger hPanel

Panduan ini memakai layout shared hosting yang aman: seluruh aplikasi Laravel berada di luar document root, sedangkan hanya isi folder `public/` yang disajikan web server.

## Persyaratan server

- PHP 8.1 atau lebih baru; aplikasi memakai Laravel 10.
- Aktifkan ekstensi PHP `PDO MySQL`, `OpenSSL`, `Mbstring`, `Fileinfo`, `Ctype`, `JSON`, `Tokenizer`, dan `DOM/XML`.
- Buat database MySQL dan pengguna database di hPanel. Gunakan host, nama database, dan username persis seperti yang diberikan hPanel.
- Aktifkan HTTPS untuk domain.
- Terminal/SSH hPanel diperlukan untuk Composer, Artisan, dan membuat symlink.

## Tata letak file

Letakkan source code pada direktori yang sama tingkatnya dengan `public_html`, bukan di dalamnya:

```text
domains/example.com/
├── app/
├── bootstrap/
├── config/
├── database/
├── images/
├── storage/
├── vendor/          # dibuat oleh Composer
├── public/          # source untuk web root
└── public_html/     # document root domain di hPanel
```

`public/index.php` menggunakan `../vendor` dan `../bootstrap`, sehingga source Laravel harus berada tepat satu tingkat di atas `public_html`. Jika lokasi document root pada akun berbeda, sesuaikan path tersebut sebelum deploy.

Unggah source project (termasuk `composer.json`, `composer.lock`, `tesGosheet/`, `dokumen/`, `images/`, dan `NiceAdmin/`) ke direktori aplikasi. Jangan unggah `.env`, `.git/`, cache pengujian, atau kredensial lokal. Pastikan `public_html/` hanya berisi file dari folder `public/`.

Symlink aset di `public/` sekarang memakai path relatif. Jangan menggantinya dengan symlink absolut dari komputer lokal. Isi `public/.user.ini` menetapkan batas unggah PDF 10 MB dan POST 12 MB; pastikan pengaturan PHP hPanel tidak menimpa nilai tersebut.

## Instalasi awal

Jalankan perintah dari direktori aplikasi—direktori yang berisi `artisan`:

```sh
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
cp .env.example .env
```

Edit `.env` di direktori aplikasi (bukan `public_html`) dan atur setidaknya:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://example.com

DB_CONNECTION=mysql
DB_HOST=<host-database-dari-hpanel>
DB_PORT=3306
DB_DATABASE=<nama-database>
DB_USERNAME=<username-database>
DB_PASSWORD=<password-database>

FILESYSTEM_DISK=public
```

Jangan gunakan nilai contoh di atas sebagai kredensial. Simpan `.env` hanya di luar document root dan jangan masukkan ke Git.

Lanjutkan instalasi:

```sh
php artisan key:generate
php artisan migrate --force
if [ ! -L public/storage ]; then php artisan storage:link; fi
cp -a public/. public_html/
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Jalankan `storage:link` di server sebelum menyalin isi `public/`, agar symlink penyimpanan yang dibuat mengarah ke direktori server yang benar. Jika symlink sudah ada, pastikan targetnya adalah `storage/app/public` di direktori aplikasi. `cp -a` mempertahankan symlink dan file tersembunyi seperti `.htaccess` serta `.user.ini`.

## Izin dan data

- Pastikan pengguna PHP hPanel dapat menulis ke `storage/`, `bootstrap/cache/`, dan `images/` (foto profil disimpan di `images/`). Hindari izin `777`; gunakan pemilik/grup akun hosting.
- Jika membawa data lama, cadangkan database, `images/`, dan `storage/app/public/` terlebih dahulu. Impor/cadangkan database melalui phpMyAdmin; jangan menjalankan `migrate:fresh`.
- Untuk database baru, jalankan migrasi, lalu daftarkan akun Admin tepercaya lewat halaman pendaftaran dengan peran Tata Administrasi. Setelah itu, setujui hanya akun tersebut di phpMyAdmin dengan kondisi yang spesifik:

  ```sql
  UPDATE petugas
  SET status = 'disetujui'
  WHERE email = 'email-admin-anda@example.com'
    AND jabatan = 'adm'
    AND status = 'menunggu';
  ```

  Masuk menggunakan kode pengguna yang didaftarkan. Setelah Admin aktif, akun Kepsek dapat dibuat dan disetujui dari menu Data Pengguna. Jangan menyetujui akun yang tidak dikenal.

## Pemeriksaan setelah deploy

1. Pastikan homepage dan login dapat dibuka melalui HTTPS.
2. Pastikan aset seperti gambar, dokumen PDF, `tesGosheet/`, dan `NiceAdmin/` tidak menghasilkan 404.
3. Uji login Admin/Kepsek, tampilan laporan KSOP, akses baca BLUD, serta unggah dan tampilkan PDF maksimal 10 MB.
4. Jika muncul HTTP 500, periksa `storage/logs/laravel.log` dan log error PHP dari hPanel. Jangan mengaktifkan `APP_DEBUG` pada situs publik.
5. Setelah mengubah `.env`, jalankan `php artisan config:clear` lalu `php artisan config:cache`.
