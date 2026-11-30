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

# Isi hanya untuk bootstrap database pertama, kemudian hapus.
BOOTSTRAP_ADMIN_NAME=
BOOTSTRAP_ADMIN_EMAIL=
BOOTSTRAP_ADMIN_CODE=
BOOTSTRAP_ADMIN_PASSWORD=
```

Ganti semua placeholder dengan nilai unik milik Anda. Kode login dan password harus berbeda dan masing-masing minimal 6 karakter; password maksimal 72 karakter. Simpan `.env` hanya di luar document root dan jangan masukkan ke Git.

Lanjutkan instalasi:

```sh
php artisan key:generate
php artisan migrate --seed --force
```

Opsi `--seed` menjalankan `InitialAdminSeeder`, yang membuat satu akun `adm` berstatus disetujui bila database masih kosong. Setelah berhasil, hapus variabel `BOOTSTRAP_ADMIN_*` dari `.env` atau pengaturan environment hPanel, lalu jalankan:

```sh
php artisan config:clear
```

Lanjutkan menyalin web root dan mengaktifkan cache:

```sh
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
- Seeder memberi akun bootstrap peran `adm` yang dapat mengelola akun, dokumen, BLUD, KSOP, serta membuka area Admin Waka. Jika database sudah berisi akun tetapi belum memiliki Admin yang disetujui, seeder berhenti dengan galat dan tidak menaikkan hak akun yang ada.
- Setelah Admin utama aktif, akun Kepsek dapat dibuat dan disetujui dari menu Data Pengguna.

## Pemeriksaan setelah deploy

1. Pastikan homepage dan login dapat dibuka melalui HTTPS.
2. Pastikan aset seperti gambar, `tesGosheet/`, dan `NiceAdmin/` tidak menghasilkan 404. PDF BLUD dibuka melalui rute aplikasi yang membaca file dari `storage/app/public/blud/`; pastikan file tetap ada dan direktori `storage/` dapat dibaca/ditulis oleh PHP.
3. Setelah mengunggah rilis yang berisi migrasi baru, jalankan `php artisan migrate --force`. PDF MPLS disimpan di `storage/app/public/mpls/`.
4. Uji login Admin/Kepsek, tampilan laporan KSOP, akses baca BLUD, serta unggah dan tampilkan PDF maksimal 10 MB.
5. Jika muncul HTTP 500, periksa `storage/logs/laravel.log` dan log error PHP dari hPanel. Jangan mengaktifkan `APP_DEBUG` pada situs publik.
6. Setelah mengubah `.env`, jalankan `php artisan config:clear` lalu `php artisan config:cache`.

Untuk rilis yang menambah atau mengubah rute, perbarui cache rute setelah source code diunggah:

```sh
php artisan route:clear
php artisan route:list --path=mpls
php artisan route:cache
php artisan view:clear
php artisan view:cache
```

Pastikan `route:list` menampilkan `GET|HEAD mpls`. Jika rute terdaftar tetapi URL tetap 404, periksa bahwa `public_html/.htaccess` dan `public_html/index.php` berasal dari folder `public/` pada rilis yang sama.
