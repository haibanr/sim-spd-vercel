# Portal Publik dan Rekrutmen SPD

Portal **Sistem Informasi Organisasi SPD (Satya Dharma Siswa / Penegak Disiplin)** menyediakan informasi organisasi, program kerja, berita, pendaftaran, dan dashboard untuk proses seleksi anggota.

## Ringkasan fitur

| Fitur | URL | Akses |
| --- | --- | --- |
| Beranda | `/` | Publik |
| Struktur dan divisi | `/struktur` | Publik |
| Daftar program kerja dan berita | `/proker` | Publik |
| Detail program kerja | `/proker/{slug}` | Publik |
| Pendaftaran | `/daftar` | Publik |
| Login | `/login` | Publik |
| Dashboard pendaftar/anggota | `/applicant/dashboard` | `applicant`, `member` |
| Dashboard dan daftar pendaftar | `/admin/dashboard`, `/admin/applicants` | `admin` |
| Pengelolaan pengumuman | `/admin/announcements` | `admin` |

## Dokumentasi fitur

### 1. Beranda publik

Beranda menjadi pintu masuk portal SPD. Hero menampilkan identitas organisasi dan tombol menuju pendaftaran serta program kerja. Bagian berikutnya merangkum statistik organisasi, program kerja terdekat, dan berita/pengumuman terbaru. Angka dan konten program kerja yang belum terhubung ke data dinamis berfungsi sebagai data awal/demo.

![Tampilan beranda SPD](docs/screenshots/01-public-home.jpeg)

### 2. Profil, struktur, dan divisi

Halaman `/struktur` mengenalkan organisasi dan divisi yang tersedia. Pilihan divisi pendaftaran berasal dari tabel `divisions`; seeder portal mengisi enam divisi awal. Periode atau data pengurus dapat diperbarui ketika sumber data kepengurusan sudah tersedia.

![Tampilan profil dan divisi](docs/screenshots/02-profile-divisions.jpeg)

### 3. Program kerja dan berita

Halaman `/proker` menampilkan daftar program kerja dengan pencarian dan filter status. Setiap kartu menuju `/proker/{slug}`, yang berisi informasi jadwal, lokasi, deskripsi, dan dokumentasi yang tersedia. Konten contoh yang belum dikelola dari database berada di controller portal dan dapat diganti dengan query/model saat modul pengelolaan proker ditambahkan.

![Daftar program kerja](docs/screenshots/03-proker-list.jpeg)

![Detail program kerja](docs/screenshots/04-proker-detail.jpeg)

### 4. Pendaftaran calon anggota

Formulir publik mengumpulkan nama, NIM/ID, email akun, password dan konfirmasi password, dua pilihan divisi, serta motivasi. Validasi memastikan email menggunakan domain `@stis.ac.id`, identitas/email belum digunakan, kedua pilihan divisi berbeda dan tersedia, serta motivasi memenuhi panjang minimum.

Pendaftaran membuat akun berperan `applicant` dan menyimpan data seleksi. Fitur unggah CV/portofolio tidak tersedia; tidak perlu menyiapkan file untuk mendaftar. Setelah pendaftaran berhasil, calon anggota dapat login untuk memantau statusnya.

Divisi harus sudah tersedia di database agar validasi pendaftaran berhasil. Untuk mengisinya, jalankan seeder portal setelah migrasi:

```powershell
php artisan db:seed --class=SpdPortalSeeder
```

### 5. Login dan akses berdasarkan peran

Autentikasi menggunakan Laravel Breeze. Halaman yang dilindungi mengharuskan pengguna login, lalu middleware membatasi akses berdasarkan peran:

- `applicant`: melihat dashboard dan status pendaftarannya.
- `member`: melihat dashboard anggota setelah diterima.
- `admin`: mengelola seleksi dan pengumuman.

Gunakan email akun yang didaftarkan dan password yang dibuat melalui formulir atau kredensial admin yang disediakan secara privat. Jangan memasukkan password admin ke README, repository, atau riwayat commit: akun admin memiliki akses penuh.

### 6. Dashboard pendaftar dan anggota

Dashboard `/applicant/dashboard` memperlihatkan ringkasan akun, pilihan divisi, status seleksi, dan pengumuman yang relevan. Pengumuman dapat ditujukan untuk semua pengguna, pendaftar, atau anggota yang diterima. Akun dengan status diterima memperoleh peran `member`.

### 7. Dashboard admin dan seleksi

Dashboard admin menampilkan ringkasan pendaftar dan aktivitas seleksi. Admin dapat membuka daftar pendaftar, mencari atau menyaring data, melihat rincian pendaftaran, lalu memperbarui status dan catatan seleksi. Pilihan status yang didukung meliputi menunggu, ditinjau, wawancara, diterima, dan ditolak. Perubahan status diterima juga mengubah peran akun menjadi `member`; status lainnya tetap sebagai `applicant`.

#### Menyiapkan akun admin

Akun admin dibuat melalui `SpdPortalSeeder`. Untuk lingkungan lokal, tentukan `SPD_ADMIN_EMAIL` dan `SPD_ADMIN_PASSWORD` pada `.env` lokal, lalu jalankan:

```powershell
php artisan db:seed --class=SpdPortalSeeder
```

Simpan kredensial hanya di penyimpanan privat yang sesuai. Jangan menggunakan password lemah atau akun uji pada database production. Untuk demo publik, gunakan lingkungan dan akun terpisah dari data produksi.

### 8. Pengumuman

Admin dapat membuat, mengubah, menghapus, menerbitkan, atau menyembunyikan pengumuman. Pengumuman memiliki judul, isi, audiens, dan waktu publikasi. Audiens yang tersedia adalah semua pengguna, pendaftar, atau anggota yang diterima. Pengumuman publik yang sudah diterbitkan dapat ditampilkan di portal; pengumuman terbatas ditampilkan sesuai peran pengguna.

## Dokumentasi screenshot

Screenshot portal publik ditampilkan pada bagian fitur di atas. Referensi seluruh screenshot, termasuk halaman login dan dashboard, tersedia di [`docs/screenshots/README.md`](docs/screenshots/README.md). Sebelum membagikan screenshot privat, samarkan nama, email, nomor identitas, catatan seleksi, dan data pribadi lainnya. Jangan memasukkan CV atau data pendaftar asli ke repository.

## Teknologi

- Laravel 13 dan PHP 8.3
- Blade, Tailwind CSS, Alpine.js, dan Vite
- Laravel Breeze untuk autentikasi
- MySQL untuk production; SQLite dapat digunakan untuk pengembangan lokal

## Menjalankan secara lokal

Persyaratan: PHP 8.3+, Composer, Node.js/npm, dan database yang dapat diakses.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
npm install
npm run build
php artisan migrate --seed
php artisan serve
```

Sesuaikan koneksi database di `.env`. File `.env` menyimpan konfigurasi privat dan tidak boleh di-commit. Untuk menggunakan MySQL remote, pastikan mesin lokal memiliki akses jaringan ke host database tersebut.

## Deployment Vercel

Repository ini menggunakan `vercel.json`, entrypoint `api/index.php`, dan community runtime `vercel-php@0.7.4` (PHP 8.3). Runtime PHP tersebut bukan runtime resmi Vercel; verifikasi konfigurasi dan hasil deployment pada akun proyek sebelum mengandalkannya di production.

1. Hubungkan repository ke Vercel dan pilih direktori proyek ini sebagai root.
2. Tambahkan environment variables melalui Vercel Project Settings: `APP_KEY`, `APP_URL`, `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`. Jangan menaruh secret di `vercel.json` atau repository.
3. Gunakan database yang dapat diakses dari Vercel. Database yang hanya menerima koneksi dari jaringan Wasmer tidak otomatis dapat diakses Vercel.
4. Jalankan migrasi satu kali setelah konfigurasi database tersedia, dari mesin yang dapat mengakses database:

   ```powershell
   php artisan migrate --force
   ```

5. Seed data awal hanya setelah memastikan koneksi menuju database yang benar. Jangan menjalankan seeder admin dengan kredensial production yang tidak dimaksudkan.

Build Vercel menjalankan `npm run build` dan menyiapkan asset Vite serta gambar publik ke `vercel-output`. Folder output statis tersebut tidak menyertakan `public/index.php`; front controller PHP ditangani sebagai function, bukan diunduh atau disajikan sebagai file statis. `.vercelignore` mengecualikan `.env`, dependency lokal, data pendaftar, dan konfigurasi deployment lama.

## Struktur kode utama

| Area | Lokasi |
| --- | --- |
| Route publik, applicant, dan admin | `routes/web.php` |
| Halaman portal dan proses pendaftaran | `app/Http/Controllers/PublicPortalController.php` |
| Validasi pendaftaran | `app/Http/Requests/StoreRegistrationRequest.php` |
| Dashboard pendaftar | `app/Http/Controllers/ApplicantDashboardController.php` |
| Dashboard dan seleksi admin | `app/Http/Controllers/AdminDashboardController.php` |
| Pengelolaan pengumuman | `app/Http/Controllers/AdminAnnouncementController.php` |
| Seeder divisi dan admin opsional | `database/seeders/SpdPortalSeeder.php` |
| Entrypoint Vercel | `api/index.php` |
| Konfigurasi deployment | `vercel.json`, `.vercelignore` |

Jalankan pengujian dengan:

```powershell
php artisan test
```
