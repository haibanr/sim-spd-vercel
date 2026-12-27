# Portal Publik dan Rekrutmen SPD

Website **Sistem Informasi Organisasi SPD (Satuan Penegak Disiplin)** Politeknik Statistika STIS. Portal menyediakan informasi organisasi untuk publik, formulir rekrutmen calon anggota, dashboard pemantauan seleksi, serta sarana administrasi bagi pengurus.

## Teknologi

- Laravel 13 dan PHP 8.3+
- Blade, Tailwind CSS 4, Alpine.js, dan Vite
- Laravel Breeze untuk login dan logout
- Eloquent ORM; SQLite dapat dipakai untuk pengembangan lokal

## Peran pengguna

| Peran | Akses utama |
| --- | --- |
| Pengunjung | Beranda, profil/divisi, proker/berita, formulir pendaftaran, dan login |
| `applicant` | Dashboard calon anggota, status pendaftaran, pengumuman yang relevan, dan file pendaftarannya |
| `member` | Dashboard anggota; akses pengumuman anggota yang diterima |
| `admin` | Dashboard admin, data dan keputusan seleksi, file pendaftar, serta CRUD pengumuman |

Rute dashboard dilindungi autentikasi dan middleware role. Akun `admin` hanya dapat masuk ke area admin, sedangkan `applicant` dan `member` diarahkan ke dashboard calon anggota.

## Peta halaman

| Halaman | URL | Keterangan |
| --- | --- | --- |
| Beranda | `/` | Pengenalan SPD, proker pilihan, berita, dan pengumuman publik |
| Profil dan divisi | `/struktur` | Profil organisasi dan divisi yang aset fotonya tersedia |
| Daftar proker | `/proker` | Pencarian, filter status, dan daftar program |
| Detail proker | `/proker/{slug}` | Informasi salah satu program |
| Pendaftaran | `/daftar` | Formulir calon anggota |
| Login | `/login` | Login akun SPD |
| Dashboard calon anggota | `/applicant/dashboard` | Status seleksi, data pendaftaran, CV, dan pengumuman |
| Dashboard admin | `/admin/dashboard` | Metrik dan pendaftar terbaru |
| Daftar pendaftar | `/admin/applicants` | Pencarian, filter status, dan pagination |
| Detail pendaftar | `/admin/applicants/{id}` | Data form, motivasi, CV, dan keputusan seleksi |
| Pengumuman admin | `/admin/announcements` | Buat, edit, terbitkan, sembunyikan, dan hapus pengumuman |

## Alur website secara bertahap

### 1. Pengunjung mengenal SPD

Pengunjung membuka beranda untuk melihat pengenalan organisasi, kegiatan, berita, dan pengumuman yang sudah dipublikasikan untuk umum. Navbar menghubungkan pengunjung ke profil/divisi, proker/berita, pendaftaran, dan login.

#### Profil dan divisi

Halaman `/struktur` menjelaskan SPD sebagai UKK Politeknik Statistika STIS dan menampilkan divisi tanpa filter periode atau bagian BPH. Kartu divisi berisi foto, nama, dan ringkasan tugas. Saat ini ada enam divisi:

- **DIKPER** — Pendidikan, Pelatihan, dan Personalia.
- **AOPP** — Absensi, Operasi, Pengamanan, dan Pelaporan.
- **PROK** — Keprotokolan.
- **AKLH** — Administrasi, Keuangan, Logistik, dan Hubungan Masyarakat.
- **DKE** — Dewan Kode Etik.
- **KOMANDO** — koordinasi tugas lapangan dan pelaksanaan arahan organisasi.

Konten divisi dan proker mengambil foto dari `storage/app/public/images`. Kartu yang aset fotonya tidak tersedia tidak ditampilkan. Informasi proker/berita saat ini berupa data contoh di `PublicPortalController`; pengumuman dikelola melalui database.

![Halaman profil dan divisi SPD](docs/screenshots/02-profile-divisions.jpeg)

#### Proker dan berita

Pada `/proker`, pengunjung dapat mencari berdasarkan nama, kategori, atau kegiatan serta menyaring status **Akan Datang**, **Berjalan**, atau **Selesai**. Memilih kartu membuka `/proker/{slug}` untuk membaca detail program. Beranda hanya menampilkan beberapa proker dan berita/dokumentasi dengan aset yang tersedia.

![Daftar proker dan filter](docs/screenshots/03-proker-list.jpeg)

![Detail salah satu proker](docs/screenshots/04-proker-detail.jpeg)

### 2. Calon anggota mengirim pendaftaran

Pengunjung membuka `/daftar`, membaca alur dan persyaratan, lalu mengirim form yang berisi nama, NIM/ID, email, password dan konfirmasi, dua pilihan divisi, motivasi, serta CV/portofolio opsional.

Sebelum data disimpan, validasi memastikan:

- Email valid dan berakhiran `@stis.ac.id`; email dinormalisasi ke huruf kecil.
- Email akun dan NIM/ID belum pernah digunakan untuk pendaftaran.
- Password minimal 8 karakter dan konfirmasinya cocok.
- Dua pilihan divisi valid dan tidak boleh sama.
- File opsional berupa PDF, DOC, atau DOCX, dengan ukuran maksimum 10 MB.
- Motivasi berisi 20–2.000 karakter.

Jika lolos validasi, sistem membuat akun ber-role `applicant` dan record pendaftaran ber-status `pending` dalam satu transaksi database. Password disimpan sebagai hash. File yang diunggah disimpan di `storage/app/public/registrations`. Jika penyimpanan database gagal setelah file diunggah, file tersebut dihapus agar tidak tertinggal.

Pendaftaran **tidak langsung membuat sesi login**. Setelah berhasil, calon anggota diarahkan ke `/login`, dengan email terisi dan pesan bahwa pendaftaran berhasil.

### 3. Pengguna login

Login menggunakan email `@stis.ac.id` dan password yang dibuat saat mendaftar. Form menyediakan opsi **Ingat saya**. Percobaan login dibatasi oleh rate limiter: maksimal lima kegagalan sebelum permintaan berikutnya ditahan sementara.

Setelah autentikasi berhasil, sesi diregenerasi dan pengguna diarahkan menurut role:

1. `admin` menuju `/admin/dashboard`.
2. `applicant` dan `member` menuju `/applicant/dashboard`.
3. Role lain diarahkan kembali ke beranda publik.

Logout dilakukan dengan mengirim form `POST /logout`; sesi diakhiri dan token CSRF diperbarui.

### 4. Calon anggota memantau seleksi

Dashboard `/applicant/dashboard` hanya memuat pendaftaran milik pengguna yang sedang login. Halaman ini menunjukkan status, catatan tahapan dari admin, ringkasan data yang dikirim, pilihan divisi, motivasi, dan tautan CV/portofolio jika ada.

Status yang dapat dilihat:

| Status | Makna di dashboard |
| --- | --- |
| `pending` | Pendaftaran diterima dan menunggu pemeriksaan |
| `review` | Berkas sedang diverifikasi |
| `interview` | Calon anggota berada pada tahap wawancara/seleksi |
| `accepted` | Calon anggota diterima sebagai anggota |
| `rejected` | Calon anggota belum diterima; catatan admin dapat menjelaskan hasil |

Stepper menampilkan **Pendaftaran masuk → Verifikasi berkas → Wawancara/seleksi → Pengumuman akhir**. Perubahan status dan catatan yang ditulis admin akan terlihat setelah calon anggota membuka atau memuat ulang dashboard.

Pengumuman yang tampil mengikuti audiens: `all` dan `applicants` tersedia bagi calon anggota; `accepted_only` baru tersedia ketika pendaftaran diterima atau akun ber-role `member`. Hanya pengumuman yang dipublikasikan dan tanggal terbitnya sudah tiba yang ditampilkan.

### 5. Admin meninjau pendaftar

Admin membuka dashboard untuk melihat jumlah seluruh pendaftar, pendaftar yang menunggu review (`pending` dan `review`), yang diterima, yang ditolak, jumlah pengumuman aktif, serta pendaftar terbaru.

1. Dari `/admin/applicants`, admin mencari berdasarkan nama, NIM/ID, atau email, lalu memfilter status. Hasil ditampilkan bertahap melalui pagination.
2. Admin membuka nama atau detail pendaftar untuk memeriksa email, pilihan divisi, motivasi, status akun, dan file CV/portofolio.
3. Admin memilih status terbaru dan menulis catatan tahapan yang akan terlihat oleh calon anggota.
4. Saat disimpan, sistem mencatat admin peninjau dan waktu peninjauan. Perubahan pendaftaran dilakukan dalam transaksi.
5. Status `accepted` mengubah role akun menjadi `member`. Status lainnya mengembalikan role menjadi `applicant` (kecuali akun admin).

Tautan unduhan CV pada dashboard calon anggota hanya mengambil file untuk pemilik akun tersebut. Area admin dilindungi role `admin`.

### 6. Admin mengelola pengumuman

Di `/admin/announcements`, admin dapat membuat, mengubah, memublikasikan/menyembunyikan, dan menghapus pengumuman. Setiap pengumuman berisi judul, isi, target audiens, dan tanggal terbit. Slug dibuat dari judul dan dibuat unik oleh aplikasi.

| Audiens | Lokasi yang menampilkan |
| --- | --- |
| `all` | Beranda publik dan dashboard calon anggota/anggota |
| `applicants` | Dashboard calon anggota |
| `accepted_only` | Dashboard pendaftar yang diterima atau anggota |

Pengumuman yang disembunyikan atau memiliki tanggal terbit di masa depan tidak ditampilkan. Pengumuman `all` yang sudah aktif juga menjadi highlight di beranda.

![Halaman pengelolaan pengumuman admin](docs/screenshots/11-admin-announcements.jpeg)

## Dokumentasi screenshot dan privasi

Screenshot portal publik ditampilkan pada bagian fitur di atas. Screenshot formulir, login, dashboard calon anggota, dan halaman admin yang saat ini berada di `docs/screenshots/` memuat nama, email, atau nomor identitas, sehingga sengaja tidak ditampilkan di README. **Samarkan data pribadi dan isian autofill pada file-file tersebut sebelum memublikasikan repository**; panduan penyimpanan ada di [`docs/screenshots/README.md`](docs/screenshots/README.md).

## Menjalankan secara lokal (PowerShell)

Persyaratan: PHP 8.3+, Composer, Node.js/npm, ekstensi PHP yang dibutuhkan Laravel, dan database yang dikonfigurasi. Untuk konfigurasi awal SQLite:

```powershell
composer install
if (-not (Test-Path '.env')) { Copy-Item .env.example .env }
php artisan key:generate
if (-not (Test-Path 'database\database.sqlite')) { New-Item -ItemType File 'database\database.sqlite' }
npm ci
php artisan migrate
```

Isi `.env` lokal dengan `SPD_ADMIN_EMAIL` (domain `@stis.ac.id`) dan `SPD_ADMIN_PASSWORD` untuk membuat akun admin melalui seeder. Untuk akun uji calon anggota, sediakan `SPD_TEST_APPLICANT_EMAIL` dan `SPD_TEST_APPLICANT_PASSWORD`; akun uji hanya dibuat pada environment `local` atau `testing`. Seeder tidak menyediakan password bawaan. Jangan commit `.env` atau membagikan nilainya.

```powershell
php artisan db:seed
php artisan storage:link
npm run build
php artisan serve
```

Buka URL yang ditampilkan oleh `php artisan serve`. Login admin menggunakan akun yang kredensialnya diset secara lokal; pendaftar biasa membuat akunnya sendiri melalui `/daftar`.

## Pengujian

```powershell
php artisan test --compact
npm run build
```

## Deploy ke Wasmer Edge

Konfigurasi Wasmer ada di `app.yaml`, `wasmer.toml`, `wasmer/php.ini`, dan `wasmer-router.php`. Aplikasi memakai PHP 8.3 WASI dengan PHP development server, mode satu request per worker, database MySQL terkelola Wasmer, dan volume persisten untuk CV serta compiled Blade views. Konfigurasi juga mempercayai reverse proxy Wasmer dan menandai cookie sesi sebagai HTTPS-only.

### Persiapan paket

1. Pasang Wasmer CLI dan login:

   ```powershell
   wasmer login
   ```

2. Buka `app.yaml` dan ganti `owner: your-wasmer-namespace` dengan namespace akun Wasmer-mu.
3. Dari root project, pasang dependency produksi dan build frontend:

   ```powershell
   composer install --no-dev --optimize-autoloader
   npm ci
   npm run build
   ```

4. Deploy dari direktori root:

   ```powershell
   wasmer deploy
   ```

`app.yaml` meminta Wasmer membuat database MySQL di region `fr-roub1` dan volume persisten untuk upload pendaftar serta compiled Blade views. Jangan mengubah atau menghapus nama volume setelah dipakai tanpa rencana migrasi data: volume yang dihapus atau diganti namanya akan kehilangan data terkait. Composer membangun manifest package Laravel di `bootstrap/cache` saat menyiapkan paket.

### Environment dan database

Jangan menaruh secret di `app.yaml`, `wasmer.toml`, atau Git. Setelah deployment pertama, tambahkan environment variables melalui dashboard Wasmer atau CLI secrets:

```powershell
$appKey = php artisan key:generate --show
wasmer app secrets create APP_KEY $appKey
wasmer app secrets create APP_URL "https://<url-aplikasi-dari-wasmer>"
wasmer app secrets create SPD_ADMIN_EMAIL "admin@stis.ac.id"
wasmer app secrets create SPD_ADMIN_PASSWORD "<password-kuat>"
```

Jika secret sudah ada, gunakan perintah `wasmer app secrets update` untuk menggantinya. `APP_URL` harus diisi dengan URL aplikasi yang benar agar URL asset dan redirect menggunakan host Wasmer.

Wasmer memberikan `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USERNAME`, dan `DB_PASSWORD`. Konfigurasi Laravel di project ini menerima `DB_NAME` sebagai fallback untuk `DB_DATABASE`; `DB_CONNECTION=mysql` sudah diset di `app.yaml`. Untuk menyiapkan tabel dan akun admin:

1. Ambil kredensial database dari dashboard atau jalankan `wasmer app database list --with-password`.
2. Masukkan kredensial itu sementara ke `.env` lokal dengan `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`. Jangan commit file tersebut.
3. Isi juga `SPD_ADMIN_EMAIL` dan `SPD_ADMIN_PASSWORD` lokal dengan kredensial admin yang ingin dibuat.
4. Jalankan migrasi dan seeder dari komputer lokal yang dapat terhubung ke database Wasmer:

   ```powershell
   php artisan migrate --force
   php artisan db:seed --force
   ```

Seeder membuat admin dari environment dan menyiapkan enam divisi. Jangan set `SPD_TEST_APPLICANT_EMAIL` atau `SPD_TEST_APPLICANT_PASSWORD` untuk database production.

### File dan request HTTP

- `wasmer.toml` hanya memaketkan source, `vendor`, hasil frontend di `public`, migration/seeder, dan foto dari `storage/app/public/images`; `.env`, database lokal, `node_modules`, serta CV lokal tidak dipaketkan.
- Router Wasmer mengirim route aplikasi ke `public/index.php`, melayani file build statis, dan menyajikan hanya asset di `/storage/images/*`. Unduhan CV tetap melalui route Laravel yang memeriksa autentikasi dan role.
- Batas PHP upload Wasmer diatur ke 12 MB per file dan 16 MB per request, di atas batas validasi aplikasi 10 MB.
- Request PHP memakai `scaling.mode: single_concurrency`; database dan file upload disimpan di layanan persisten, bukan filesystem sementara instance.

**Batas verifikasi:** Wasmer CLI tidak tersedia di environment pengembangan ini, jadi paket belum diuji dengan `wasmer deploy` atau runtime WASI Wasmer. Sebelum dipakai production, verifikasi bahwa image PHP Wasmer menyediakan extension PDO MySQL yang dibutuhkan Laravel dan koneksi ke managed database berhasil.

## Lokasi kode penting

| Area | Lokasi |
| --- | --- |
| Route publik, applicant, dan admin | `routes/web.php` |
| Login dan logout | `routes/auth.php`, `app/Http/Controllers/Auth/` |
| Konten publik dan pendaftaran | `app/Http/Controllers/PublicPortalController.php` |
| Dashboard calon anggota | `app/Http/Controllers/ApplicantDashboardController.php` |
| Seleksi dan dashboard admin | `app/Http/Controllers/AdminDashboardController.php` |
| CRUD pengumuman | `app/Http/Controllers/AdminAnnouncementController.php` |
| Validasi form | `app/Http/Requests/` |
| Model dan relasi | `app/Models/` |
| Role middleware | `app/Http/Middleware/EnsureRole.php`, terdaftar di `bootstrap/app.php` |
| Seeder admin/divisi | `database/seeders/SpdPortalSeeder.php` |
| Konfigurasi Wasmer Edge | `app.yaml`, `wasmer.toml`, `wasmer/php.ini`, `wasmer-router.php` |

## Catatan deployment

- Jangan commit `.env`, database lokal, CV/portofolio pendaftar, atau kredensial akun. Rahasia production harus disediakan melalui environment platform hosting.
- Aset portal berada di `storage/app/public/images`; di lokal, `php artisan storage:link` membuat aset tersedia melalui web. Untuk Wasmer, router mengirim asset `/storage/images/*` dari lokasi tersebut.
- Gunakan database dan penyimpanan file persisten untuk production. SQLite lokal dan filesystem sementara tidak cocok untuk penyimpanan jangka panjang pada platform serverless.
