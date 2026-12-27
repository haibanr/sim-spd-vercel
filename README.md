# Portal Publik dan Rekrutmen SPD

Website **Sistem Informasi Organisasi SPD (Satya Dharma Siswa / Penegak Disiplin)**. Portal berisi informasi organisasi, program kerja, berita, pendaftaran anggota, dashboard pendaftar, dan administrasi seleksi.

## Teknologi

- Laravel 13, PHP 8.3, Blade
- Tailwind CSS 4, Alpine.js, dan Vite
- Laravel Breeze untuk autentikasi
- MySQL untuk production; SQLite dapat digunakan untuk pengembangan lokal

## Fitur dan halaman

| Halaman | URL | Akses |
| --- | --- | --- |
| Beranda, struktur, proker | `/`, `/struktur`, `/proker` | Publik |
| Detail proker | `/proker/{slug}` | Publik |
| Pendaftaran | `/daftar` | Publik |
| Login | `/login` | Publik |
| Dashboard pendaftar/anggota | `/applicant/dashboard` | `applicant`, `member` |
| Dashboard dan daftar pendaftar | `/admin/dashboard`, `/admin/applicants` | `admin` |
| Pengumuman | `/admin/announcements` | `admin` |

Form pendaftaran menyimpan identitas, email akun `@stis.ac.id`, pilihan divisi, dan motivasi. Pendaftaran tidak menerima CV atau unggahan file. Dashboard admin mengelola status seleksi dan pengumuman.

## Menjalankan lokal

Perlu PHP 8.3+, Composer, Node.js/npm, dan database lokal.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
npm install
npm run build
php artisan migrate --seed
php artisan serve
```

Sesuaikan koneksi database dan, bila membuat admin melalui seeder, isi `SPD_ADMIN_EMAIL` serta `SPD_ADMIN_PASSWORD` di `.env` lokal. Jangan commit `.env`.

## Deploy ke Vercel

Konfigurasi menggunakan `vercel.json`, entrypoint `api/index.php`, dan community runtime `vercel-php@0.7.4` (PHP 8.3). Runtime PHP ini bukan runtime resmi atau dukungan Vercel; dokumentasi runtime menyarankan container untuk proyek PHP baru. Verifikasi deployment pada akun Vercel sebelum mengandalkannya di production.

1. Hubungkan repository ke Vercel dan pilih folder project ini sebagai root.
2. Tambahkan environment variables melalui Vercel Project Settings. Jangan menaruh secret di `vercel.json`:
   - `APP_KEY` — buat sekali dengan `php artisan key:generate --show`, lalu simpan langsung sebagai secret di Vercel.
   - `APP_URL` — URL deployment Vercel yang aktif.
   - `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`.
3. Gunakan database MySQL yang sudah ada jika host-nya dapat diakses dari Vercel; konfigurasi ini tidak membuat database baru. MySQL yang hanya dapat diakses dari jaringan Wasmer tidak otomatis dapat diakses Vercel.
4. Jalankan migrasi satu kali setelah environment database tersedia, bukan pada setiap request:

   ```powershell
   php artisan migrate --force
   ```

   Jalankan perintah dari mesin yang dapat mengakses database tersebut. Jika perlu membuat admin awal, isi `SPD_ADMIN_EMAIL` dan `SPD_ADMIN_PASSWORD` di environment lokal untuk seeder, lalu jalankan `php artisan db:seed --force` sekali. Jangan gunakan akun uji pada database production.

Build Vercel menjalankan `npm run build` dan menyiapkan asset Vite serta foto publik ke `vercel-output`. Folder ini sengaja tidak berisi `public/index.php`, agar front controller PHP hanya dijalankan sebagai function dan tidak terlayani sebagai file statis. Konfigurasi memakai `functions` agar perintah build berjalan tanpa legacy `builds` yang mengabaikan Build Settings. Filesystem function Vercel read-only selain `/tmp`; compiled views dan cache bootstrap diarahkan ke `/tmp`, sedangkan session dan cache aplikasi memakai database. Fitur upload dan unduh CV dihapus agar pendaftaran tidak bergantung pada penyimpanan file persisten. `.vercelignore` mengecualikan `.env`, dependency lokal, data pendaftar, dan konfigurasi Wasmer lama.

## Dokumentasi screenshot dan privasi

Screenshot portal publik ada di `docs/screenshots/`. Screenshot formulir, login, dashboard, dan halaman admin dapat memuat data pribadi; samarkan nama, email, nomor identitas, dan isian autofill sebelum memublikasikan repository.

## Kode penting

| Area | Lokasi |
| --- | --- |
| Route | `routes/web.php` |
| Portal publik dan pendaftaran | `app/Http/Controllers/PublicPortalController.php` |
| Dashboard pendaftar | `app/Http/Controllers/ApplicantDashboardController.php` |
| Dashboard dan seleksi admin | `app/Http/Controllers/AdminDashboardController.php` |
| Validasi pendaftaran | `app/Http/Requests/StoreRegistrationRequest.php` |
| Entrypoint Vercel | `api/index.php` |
| Konfigurasi deployment | `vercel.json`, `.vercelignore` |

Jalankan tes dengan `php artisan test`.
