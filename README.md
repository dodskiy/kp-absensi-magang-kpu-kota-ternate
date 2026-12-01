# Website Absensi Peserta Magang — KPU Kota Ternate

Aplikasi web pencatatan kehadiran peserta magang/kerja praktik secara digital untuk Komisi Pemilihan Umum (KPU) Kota Ternate.

## Prasyarat

| Komponen | Versi Minimum |
|---|---|
| PHP | 8.2+ |
| Composer | 2.x |
| MySQL / MariaDB | 8.x / 10.x |
| Node.js | 18+ |
| NPM | 9+ |

> Disarankan menggunakan **Laragon** (sudah terinstal di mesin ini) atau XAMPP.

## Instalasi

```bash
# 1. Clone atau masuk ke direktori proyek
cd "project kp  kpu kota ternate"

# 2. Install dependensi PHP
composer install

# 3. Install dependensi frontend & build
npm install && npm run build

# 4. Salin & konfigurasi environment
cp .env.example .env   # sudah dikonfigurasi, tinggal sesuaikan
php artisan key:generate

# 5. Buat database (melalui phpMyAdmin atau CLI)
#    Nama: absensi_magang_kpu
#    Collation: utf8mb4_unicode_ci

# 6. Jalankan migrasi & seeder
php artisan migrate --seed

# 7. Buat symlink storage
php artisan storage:link

# 8. Jalankan server
php artisan serve
```

## Konfigurasi .env Penting

```
APP_TIMEZONE=Asia/Jayapura
DB_DATABASE=absensi_magang_kpu
DB_USERNAME=root
DB_PASSWORD=
```

## Akun Default (Seeder)

| Role | Email | Username | Password |
|---|---|---|---|
| Admin | admin@kpu-ternate.go.id | admin | kputernate123 |
| Pembimbing | pembimbing@kpu-ternate.go.id | pembimbing1 | kputernate123 |
| Peserta | peserta@kpu-ternate.go.id | 202301001 | kputernate123 |

> **Penting:** Ganti password setelah login pertama kali. Semua akun pada database
> pengembangan memakai password `kputernate123`.

## Fitur Utama

### Peserta Magang
- Dashboard ringkasan harian & bulanan
- Absen masuk & pulang (jam digital real-time WIT)
- Validasi geolokasi (toggle on/off oleh Admin)
- Foto selfie opsional saat absen masuk
- Pengajuan izin/sakit dengan lampiran
- Logbook kegiatan harian
- Riwayat absensi dengan filter

### Pembimbing
- Dashboard peserta bimbingan hari ini
- Setujui/tolak pengajuan izin/sakit
- Rekap kehadiran per peserta & periode
- Catatan pada logbook peserta

### Admin
- CRUD pengguna & data peserta magang
- Pengaturan jam kerja, hari kerja, & lokasi kantor
- Manajemen hari libur
- Rekap seluruh kehadiran dengan filter lengkap
- Ekspor laporan ke **PDF** dan **Excel**
- Koreksi absensi manual (tercatat di log audit)
- Log aktivitas sistem

## Scheduler (Penandaan Alpha Otomatis)

Peserta yang tidak absen dan tidak izin ditandai **Alpha** secara otomatis pada pukul 23:55 WIT.

```bash
# Jalankan scheduler di lokal
php artisan schedule:work

# Atau jalankan manual untuk tanggal tertentu
php artisan app:mark-alpha --date=2026-11-26
```

## Struktur Role & Middleware

| Role | Prefix URL | Middleware |
|---|---|---|
| Peserta | `/dashboard`, `/absensi`, `/riwayat`, `/izin`, `/logbook` | `role:peserta` |
| Pembimbing | `/pembimbing/*` | `role:pembimbing` |
| Admin | `/admin/*` | `role:admin` |

## Teknologi

- **Backend:** Laravel 11 (PHP 8.3)
- **Frontend:** Blade + Tailwind CSS (via Laravel Breeze)
- **Database:** MySQL (phpMyAdmin / Laragon)
- **Ekspor:** barryvdh/laravel-dompdf (PDF), maatwebsite/excel (Excel)
- **Zona Waktu:** Asia/Jayapura (WIT)
- **UI:** Tema putih bersih (#FFFFFF), font Inter

## Lisensi

Proyek kerja praktik — hak cipta milik KPU Kota Ternate.
