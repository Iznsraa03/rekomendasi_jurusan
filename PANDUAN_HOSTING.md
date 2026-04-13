# 🚀 Panduan Hosting Laravel di Shared Hosting

> Panduan ini khusus untuk mendeploy aplikasi **Sistem Rekomendasi Jurusan** (Laravel 12) ke **Shared Hosting** menggunakan **MySQL** dengan domain yang sudah dimiliki.

---

## 📋 Prasyarat

Pastikan Anda sudah memiliki:
- ✅ Akun shared hosting aktif (Niagahoster / Rumahweb / Hostinger / dll)
- ✅ Domain yang sudah terdaftar dan diarahkan ke hosting
- ✅ Akses ke **cPanel** hosting
- ✅ Akses **File Manager** atau FTP client (seperti FileZilla)
- ✅ Akses **phpMyAdmin** untuk manajemen database

---

## 🗂️ Tahapan Overview

```
1. Persiapan file di lokal
2. Buat database MySQL di cPanel
3. Upload file ke hosting
4. Konfigurasi file .env
5. Arahkan domain ke folder public
6. Jalankan perintah artisan via SSH / Terminal
7. Uji coba aplikasi
```

---

## LANGKAH 1 — Persiapan File di Lokal

### 1.1 Pastikan Aplikasi Berjalan di Lokal

Sebelum deploy, pastikan aplikasi berjalan dengan baik di lingkungan lokal:

```bash
php artisan serve
```

### 1.2 Optimasi untuk Production

Jalankan perintah berikut di terminal lokal untuk mengoptimasi aplikasi:

```bash
# Install dependency tanpa package dev
composer install --optimize-autoloader --no-dev

# Cache konfigurasi, route, dan view
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 1.3 Buat File ZIP Proyek

Zip seluruh folder proyek Laravel **kecuali** folder berikut agar lebih ringan:
- `.git/`
- `node_modules/`
- `storage/framework/cache/`
- `storage/framework/sessions/`
- `storage/framework/views/`

> 💡 **Tips:** Di terminal, gunakan perintah berikut untuk membuat zip yang bersih:
> ```bash
> zip -r rekomendasi_jurusan.zip . \
>   --exclude "*.git*" \
>   --exclude "*node_modules*" \
>   --exclude "*storage/framework/cache*" \
>   --exclude "*storage/framework/sessions*" \
>   --exclude "*storage/framework/views*"
> ```

---

## LANGKAH 2 — Buat Database MySQL di cPanel

### 2.1 Buka MySQL Databases

1. Login ke **cPanel** hosting Anda
2. Cari menu **"MySQL Databases"** atau **"Database MySQL"**
3. Klik untuk membukanya

### 2.2 Buat Database Baru

1. Di bagian **"Create New Database"**, isi nama database:
   ```
   nama_database: rekomendasi_jurusan
   ```
   > ⚠️ Nama database akan otomatis diberi prefix username cPanel Anda, contoh: `usercpanel_rekomendasi_jurusan`

2. Klik **"Create Database"**

### 2.3 Buat User Database

1. Scroll ke bawah ke bagian **"MySQL Users"**
2. Isi **Username** dan **Password** yang kuat
   ```
   Username : rekomendasi_user
   Password : [password yang kuat]
   ```
3. Klik **"Create User"**

### 2.4 Hubungkan User ke Database

1. Scroll ke bagian **"Add User to Database"**
2. Pilih user dan database yang baru dibuat
3. Klik **"Add"**
4. Di halaman privileges, pilih **"ALL PRIVILEGES"**
5. Klik **"Make Changes"**

> 📝 **Catat informasi berikut untuk digunakan di file `.env`:**
> - Database name: `usercpanel_rekomendasi_jurusan`
> - Username: `usercpanel_rekomendasi_user`
> - Password: `[password yang Anda buat]`
> - Host: `localhost`

---

## LANGKAH 3 — Upload File ke Hosting

### Opsi A: Via File Manager cPanel (Mudah)

1. Buka **File Manager** di cPanel
2. Navigasi ke direktori **`home`** (bukan `public_html` dulu)
3. Klik **"Upload"** dan upload file ZIP proyek
4. Setelah upload selesai, klik kanan file ZIP → **"Extract"**
5. Rename folder hasil ekstrak menjadi `rekomendasi_jurusan`

Struktur direktori di hosting akan terlihat seperti ini:
```
/home/usercpanel/
├── public_html/          ← domain utama mengarah ke sini
└── rekomendasi_jurusan/  ← folder proyek Laravel
    ├── app/
    ├── config/
    ├── public/           ← ini yang perlu diarahkan ke domain
    ├── ...
    └── vendor/
```

### Opsi B: Via FTP (FileZilla)

1. Buka **FileZilla**
2. Isi koneksi FTP:
   - **Host:** `ftp.namadomain.com`
   - **Username:** username cPanel
   - **Password:** password cPanel
   - **Port:** `21`
3. Upload seluruh file proyek ke `/home/usercpanel/rekomendasi_jurusan/`

---

## LANGKAH 4 — Konfigurasi File `.env`

### 4.1 Salin File `.env.example`

Di **File Manager** cPanel:
1. Masuk ke folder `rekomendasi_jurusan/`
2. Temukan file `.env.example`
3. Klik kanan → **"Copy"** → rename menjadi `.env`

### 4.2 Edit File `.env`

Klik kanan file `.env` → **"Edit"**, lalu sesuaikan isi berikut:

```env
APP_NAME="Rekomendasi Jurusan"
APP_ENV=production
APP_KEY=                        # akan diisi di langkah berikutnya
APP_DEBUG=false                 # WAJIB false di production!
APP_URL=https://namadomain.com  # ganti dengan domain Anda

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=usercpanel_rekomendasi_jurusan   # sesuaikan
DB_USERNAME=usercpanel_rekomendasi_user       # sesuaikan
DB_PASSWORD=password_database_anda            # sesuaikan

CACHE_STORE=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
```

> ⚠️ **PENTING:** Pastikan `APP_DEBUG=false` di production untuk mencegah informasi sensitif terekspos ke pengguna.

---

## LANGKAH 5 — Arahkan Domain ke Folder `public`

Ini adalah langkah **paling krusial** di shared hosting. Laravel hanya boleh mengekspos folder `public/` ke publik, bukan seluruh folder proyek.

### Opsi A: Menggunakan Subdomain / Addon Domain (Direkomendasikan)

1. Di cPanel, buka **"Addon Domains"** atau **"Subdomains"**
2. Arahkan domain ke path: `/home/usercpanel/rekomendasi_jurusan/public`
3. Simpan pengaturan

### Opsi B: Memindahkan Isi `public/` ke `public_html/`

Jika domain utama mengarah ke `public_html/`, lakukan langkah berikut:

**1. Pindahkan isi folder `public/` ke `public_html/`:**
- Salin semua file dari `rekomendasi_jurusan/public/` ke `public_html/`
- (termasuk `index.php`, `.htaccess`, `favicon.ico`, dll)

**2. Edit file `public_html/index.php`:**

Ubah path yang mengarah ke `vendor` dan `bootstrap`:

```php
// Sebelum:
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

// Sesudah (sesuaikan dengan path absolut di hosting):
require __DIR__.'/../rekomendasi_jurusan/vendor/autoload.php';
$app = require_once __DIR__.'/../rekomendasi_jurusan/bootstrap/app.php';
```

**3. Edit file `public_html/.htaccess`** (jika diperlukan):

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

### Opsi C: Symlink via SSH (Jika SSH tersedia)

```bash
ln -s /home/usercpanel/rekomendasi_jurusan/public /home/usercpanel/public_html
```

---

## LANGKAH 6 — Jalankan Perintah Artisan

### Jika Hosting Mendukung SSH (Terminal)

Login via SSH lalu masuk ke folder proyek:

```bash
ssh username@namadomain.com
cd ~/rekomendasi_jurusan
```

Kemudian jalankan perintah berikut **satu per satu**:

```bash
# 1. Generate APP_KEY
php artisan key:generate

# 2. Jalankan migrasi database
php artisan migrate --force

# 3. Jalankan seeder (jika diperlukan)
php artisan db:seed --force

# 4. Cache konfigurasi untuk production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 5. Set permission storage dan cache
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

### Jika Hosting TIDAK Mendukung SSH

Gunakan **artisan via web** dengan membuat file sementara:

**1. Buat file `artisan_web.php` di folder `public/`:**

```php
<?php
// HAPUS FILE INI SETELAH SELESAI DIGUNAKAN!
define('LARAVEL_START', microtime(true));
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$command = $_GET['cmd'] ?? 'list';
$status = $kernel->call($command);
echo "<pre>" . $kernel->output() . "</pre>";
```

**2. Akses via browser:**
```
https://namadomain.com/artisan_web.php?cmd=key:generate
https://namadomain.com/artisan_web.php?cmd=migrate --force
https://namadomain.com/artisan_web.php?cmd=db:seed --force
https://namadomain.com/artisan_web.php?cmd=config:cache
```

**3. ⚠️ WAJIB: Hapus `artisan_web.php` setelah selesai!** File ini sangat berbahaya jika dibiarkan di production.

---

## LANGKAH 7 — Konfigurasi Permission File & Folder

Pastikan permission folder berikut sudah benar agar Laravel dapat menulis file:

| Folder | Permission |
|---|---|
| `storage/` | `775` |
| `storage/app/` | `775` |
| `storage/framework/` | `775` |
| `storage/logs/` | `775` |
| `bootstrap/cache/` | `775` |

Di File Manager cPanel:
1. Klik kanan folder `storage/` → **"Change Permissions"**
2. Set ke `775`
3. Centang **"Recurse into subdirectories"**
4. Ulangi untuk `bootstrap/cache/`

---

## LANGKAH 8 — Import Database (Jika Ada Data Awal)

Jika Anda ingin mengimpor data dari database lokal:

### 8.1 Export dari Lokal

```bash
# Di terminal lokal
mysqldump -u root -p nama_database_lokal > backup_database.sql
```

### 8.2 Import ke Hosting via phpMyAdmin

1. Buka **phpMyAdmin** di cPanel
2. Pilih database yang sudah dibuat tadi
3. Klik tab **"Import"**
4. Pilih file `backup_database.sql`
5. Klik **"Go"**

> 💡 Alternatif: Jika data dikelola lewat seeder, cukup jalankan `php artisan db:seed --force` via SSH atau artisan_web.php.

---

## LANGKAH 9 — Uji Coba Aplikasi

1. Buka browser dan akses `https://namadomain.com`
2. Pastikan halaman tampil dengan benar
3. Coba login dan semua fitur utama
4. Cek file log jika ada error:
   ```
   storage/logs/laravel.log
   ```

---

## 🔧 Troubleshooting Umum

### ❌ Error: "No application encryption key has been specified"
**Solusi:** Jalankan `php artisan key:generate` atau isi `APP_KEY` di `.env` secara manual.

### ❌ Error 500 (Internal Server Error)
**Solusi:**
- Pastikan `APP_DEBUG=true` sementara untuk melihat error detail
- Cek permission folder `storage/` dan `bootstrap/cache/`
- Cek file `storage/logs/laravel.log`
- Pastikan `vendor/` ter-upload dengan lengkap

### ❌ Error: "SQLSTATE: Access denied for user"
**Solusi:** Periksa kembali `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` di `.env`. Pastikan user sudah diberi akses ALL PRIVILEGES ke database.

### ❌ Halaman CSS/JS tidak tampil (404)
**Solusi:**
- Pastikan file `public/.htaccess` ter-upload
- Pastikan mod_rewrite aktif di hosting
- Pastikan domain sudah diarahkan ke folder `public/`

### ❌ Error: "The stream or file storage/logs/laravel.log could not be opened"
**Solusi:** Jalankan `chmod -R 775 storage/` atau atur permission lewat File Manager cPanel.

### ❌ Error: "Class not found" atau "Target class does not exist"
**Solusi:** Jalankan `composer dump-autoload` via SSH, atau pastikan file `vendor/` sudah ter-upload lengkap.

---

## 🔒 Keamanan di Production

Setelah berhasil deploy, lakukan langkah keamanan berikut:

```env
# Di file .env
APP_DEBUG=false        # Matikan debug mode
APP_ENV=production     # Set environment ke production
```

- ✅ Pastikan folder `storage/` tidak dapat diakses langsung via URL
- ✅ Pastikan file `.env` tidak dapat diakses via URL
- ✅ Hapus file `artisan_web.php` jika pernah dibuat
- ✅ Gunakan HTTPS (SSL Certificate) — biasanya tersedia gratis via Let's Encrypt di cPanel
- ✅ Aktifkan SSL di cPanel: **"SSL/TLS"** → **"Let's Encrypt"**

---

## 📁 Struktur Akhir di Hosting

```
/home/usercpanel/
├── public_html/                    ← atau diarahkan langsung ke public/
│   ├── index.php                   ← entry point Laravel
│   ├── .htaccess
│   └── [assets: css, js, images]
│
└── rekomendasi_jurusan/            ← folder proyek (di luar public_html)
    ├── app/
    ├── bootstrap/
    ├── config/
    ├── database/
    ├── .env                        ← konfigurasi production
    ├── public/                     ← isi dipindah ke public_html/
    ├── resources/
    ├── routes/
    ├── storage/
    └── vendor/
```

---

## ✅ Checklist Deploy

- [ ] File proyek ter-upload ke hosting
- [ ] Database MySQL sudah dibuat dan user sudah diberi akses
- [ ] File `.env` sudah dikonfigurasi dengan benar
- [ ] `APP_KEY` sudah di-generate
- [ ] Domain diarahkan ke folder `public/`
- [ ] Migrasi database sudah dijalankan (`migrate --force`)
- [ ] Permission `storage/` dan `bootstrap/cache/` sudah `775`
- [ ] SSL/HTTPS sudah aktif
- [ ] `APP_DEBUG=false` di production
- [ ] Uji coba semua fitur utama
- [ ] File `artisan_web.php` sudah dihapus (jika pernah dibuat)

---

*Panduan ini dibuat untuk proyek Laravel 12 — Sistem Rekomendasi Jurusan*
*Shared Hosting + MySQL + Domain Sendiri*
