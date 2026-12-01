# AGENTS.md

Aplikasi absensi peserta magang KPU Kota Ternate (Laravel 11 + Blade + Tailwind 3 + Alpine + Vite).

## Quick start

```powershell
# MySQL (Laragon) harus jalan di 127.0.0.1:3306 — tanpa ini semua halaman error SQLSTATE[HY000] [2002]
php artisan migrate --seed      # sekali saja; seeder mereset password user bawaan
php artisan serve               # http://127.0.0.1:8000
npm run dev                     # atau: npm run build (produksi)
```

Database dev: `absensi_magang_kpu`, user `root`, password kosong. `.env` memakai
`SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=database`,
jadi database harus ada bahkan hanya untuk login.

## Akun dev

| Peran | Login | Password |
| --- | --- | --- |
| Admin | `admin` / `admin@kpu-ternate.go.id` | `kputernate123` |
| Pembimbing | `pakandika` / `pembimbing@kpu-ternate.go.id` | `kputernate123` |
| Peserta | `dodipratama` / `peserta@kpu-ternate.go.id` | `kputernate123` |
| Peserta | `gibranhayder` / `gibran@kpu-ternate.go.id` | `kputernate123` |

- Login menerima email **atau** username (`LoginRequest`).
- Akun `is_active = false` ditolak. Peserta juga ditolak jika tanggal hari ini di luar
  `interns.start_date`–`end_date`.
- Registrasi publik tidak ada; user dibuat admin lewat `/admin/users`.
- `db:seed` mereset password tiga user bawaan — jangan jalankan jika password sudah dikustom.

## Testing

```powershell
php artisan test
```

`phpunit.xml` memakai SQLite `:memory:`. Jangan hapus itu: `RefreshDatabase` akan
menghapus database MySQL dev yang asli. Suite saat ini: 25 passed.

## Struktur UI

- Layout utama: `resources/views/layouts/app.blade.php` (sidebar putih desktop,
  drawer mobile, header sticky, bottom nav khusus peserta).
- Navigasi per peran: `resources/views/layouts/partials/nav-links.blade.php`.
- Ikon SVG: `<x-nav-icon name="..." />` (`resources/views/components/nav-icon.blade.php`).
- Badge status: `<x-status-badge :status="..." />` — monokrom.
- Komponen dashboard: `<x-stat-card>`, `<x-attendance-bar>`, `<x-empty-state>`,
  `<x-avatar>` di `resources/views/components/`.
- Tipografi: Inter untuk body, Poppins untuk heading/angka (`font-display`).
- Token & komponen: `resources/css/app.css` (`.card`, `.stat-card`, `.icon-tile`,
  `.quick-link`, `.btn-primary`, `.btn-secondary`, `.btn-ghost`, `.btn-danger`,
  `.table-th`, `.table-td`, `.stat-label`, `.stat-value`, `.progress-track`,
  `.seg-bar`, `.alert-success`, `.alert-error`, `.empty-state`) dan `tailwind.config.js`.

### Aturan tema

Tema **putih/netral saja**: `bg-white`, border/text `neutral-*`, aksen `neutral-900`.
Jangan tambahkan emerald/rose/amber/sky/indigo/merah/hijau. Tombol utama hitam
(`bg-neutral-900`) demi kontras. Teks UI berbahasa Indonesia. Gunakan `font-display`
(Poppins) hanya untuk heading, angka statistik, dan label kecil; body tetap Inter.
Hormati `prefers-reduced-motion` dan sertakan `aria-label` pada elemen non-teks.

## Gotchas

- `resources/views/layouts/navigation.blade.php` dan `welcome.blade.php` adalah sisa
  Breeze; tidak dipakai layout aplikasi.
- `resources/views/admin/laporan/pdf.blade.php` memakai CSS inline dan sengaja tidak
  ikut konversi kelas Tailwind.
- `update_users.php` di root adalah helper manual sekali pakai, bukan bagian aplikasi.
- Setelah mengubah Blade/CSS jalankan `npm run build`; aset lama ada di `public/build`.
- Route dashboard ditentukan `User::dashboardRoute()`; controller auth memakai itu,
  bukan `route('dashboard')`.
