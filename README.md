# Medilab Landing Page

Website company profile dan landing page **PT Prima Indo Medilab** yang dibangun dengan Laravel, Vite, serta CSS dan JavaScript custom.

## Fitur Utama

- **Halaman publik**
  - Beranda (`/`)
  - Tentang Kami (`/tentang`)
  - Layanan (`/layanan`) + 10 halaman detail layanan (`/layanan/{slug}`)
  - Dokter (`/dokter`) + 6 halaman detail dokter (`/dokter/{slug}`)
  - Artikel & Berita (`/artikel`) + detail artikel (`/artikel/{slug}`)
  - Hubungi Kami (`/hubungi-kami`) dengan form kontak yang tersimpan ke database
- **Animasi & transisi**
  - Navbar glass sticky dengan animasi masuk menu utama
  - Hero, teks, gambar, kartu, tab, accordion, dan counter statistik
  - Mendukung `prefers-reduced-motion`
- **Admin CMS** (`/admin`)
  - Login admin (`/admin/login`) dengan tema hijau muda
  - Dashboard ringkasan konten
  - Kotak masuk pesan dari form Hubungi Kami (`/admin/pesan`)

## Teknologi

- PHP 8.3+ & Laravel 13
- Vite 7
- Plus Jakarta Sans (lokal di `public/fonts`)
- MySQL / MariaDB

## Instalasi

1. Clone repository lalu masuk ke foldernya:

   ```bash
   git clone https://github.com/darrennicholas/medilablandingpage.git
   cd medilablandingpage
   ```

2. Install dependency:

   ```bash
   composer install
   npm install
   ```

3. Salin konfigurasi environment dan buat application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Sesuaikan koneksi database di `.env`, lalu buat database `medilablandingpage` (default MySQL di Laragon: user `root`, password kosong).

5. Jalankan migrasi dan seeder admin:

   ```bash
   php artisan migrate
   php artisan db:seed --class=AdminUserSeeder
   ```

6. Build aset frontend:

   ```bash
   npm run build
   ```

7. Jalankan aplikasi melalui Laragon (`http://medilablandingpage.test`) atau:

   ```bash
   php artisan serve
   ```

## Akun Admin

- URL login: `/admin/login`
- Email: `dev@developer.com`
- Password: `developer`

> Ganti password akun admin sebelum digunakan di lingkungan produksi.

## Rute Penting

| Rute | Keterangan |
| --- | --- |
| `/` | Beranda |
| `/tentang` | Tentang Kami |
| `/layanan` | Daftar layanan |
| `/layanan/{slug}` | Detail layanan |
| `/dokter` | Daftar dokter |
| `/dokter/{slug}` | Detail dokter |
| `/artikel` | Artikel & Berita |
| `/artikel/{slug}` | Detail artikel |
| `/hubungi-kami` | Form kontak |
| `/admin` | Dashboard admin (butuh login) |
| `/admin/login` | Login admin |
| `/admin/pesan` | Pesan masuk (butuh login) |

## Catatan

- File `.env`, `vendor`, `node_modules`, `public/build`, log/cache, dan database SQLite lokal tidak di-commit (lihat `.gitignore`).
- Setelah mengubah CSS/JS di `resources/`, jalankan `npm run build`.
- Setelah mengubah Blade, jalankan `php artisan view:clear` bila view lama masih ter-cache.
