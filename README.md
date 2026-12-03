# PerpusCeria — Sistem Perpustakaan Digital Lokal

**PerpusCeria** adalah aplikasi perpustakaan digital berbasis web yang dibangun menggunakan **CodeIgniter 4** dan dirancang untuk berjalan 100% *offline* di server lokal (**Debian** / jaringan LAN sekolah atau komunitas). Aplikasi ini ditujukan bagi siswa jenjang **SD/MI, SMP, SMA**, maupun **masyarakat umum**, dengan tampilan antarmuka *Glassmorphism* (Merah-Putih-Ungu) yang responsif dan ramah anak.

---

## Fitur Utama

### 1. Halaman Utama & Katalog Publik
- **Flipbook Reader Interaktif 3D:** Animasi membuka dan membalik halaman buku secara nyata menggunakan **PDF.js** (`.mjs`) dan **StPageFlip**, dilengkapi fitur *Jump to Page* (lompat halaman), *Zoom In/Out*, mode layar penuh (*Fullscreen*), navigasi *keyboard*, dan efek suara membalik kertas (*Web Audio API* / `.mp3` lokal).
- **Pembatasan Pratinjau (Preview):** Pengunjung tanpa akun (tamu) dapat membaca maksimal **2 halaman pertama** sebagai pratinjau; pengguna terdaftar mendapatkan akses baca penuh serta fitur unduh PDF.
- **Live Search & Filter Dinamis (AJAX):** Pencarian judul/penulis secara *real-time* (jeda *debounce* 300ms), filter jenjang (**SD/MI, SMP, SMA, Umum**), filter **Target Kelas** (Kelas 1–12), filter kategori, dan *pagination* dinamis (**10 / 20 / 30** buku per halaman).
- **Indikator & Toggle Favorit:** Penanda visual status favorit pada sampul buku dengan notifikasi *Toast* tanpa memuat ulang halaman.

### 2. Autentikasi & Hak Akses (Role-Based)
- **Registrasi Praktis:** Pendaftaran anggota baru tanpa memerlukan email maupun NISN (cukup nama lengkap, *username*, kategori jenjang, dan kata sandi).
- **3 Tingkatan Peran:** `superadmin` (dikonfigurasi melalui `.env`), `admin`, dan `user`.

### 3. Dashboard User (Siswa & Umum)
- **Gamifikasi Lencana Baca (*Reading Badges*):** Penghargaan otomatis berdasarkan jumlah buku yang dibaca (*Pembaca Baru*, *Kutu Buku Pemula*, *Penjelajah Cerita*, *Bintang Perpustakaan*).
- **Lanjutkan Membaca:** Menyimpan dan melanjutkan halaman terakhir yang dibaca secara otomatis.
- **Buku Favorit (*Bookmark*):** Manajemen daftar bacaan simpanan secara *real-time*.
- **Pengaturan Akun Mandiri:** Pembaruan profil dan kata sandi pengguna.

### 4. Dashboard Admin & Pemeliharaan Sistem
- **Statistik & Laporan:** Ringkasan jumlah buku, anggota per jenjang, statistik pengunjung harian, serta daftar **5 Buku Terpopuler**.
- **Manajemen Koleksi Buku:** Unggah PDF, ekstraksi sampul otomatis dari Halaman 1 PDF (atau unggah gambar terpisah), pembersihan *slug* ASCII otomatis, filter multi-kriteria, paginasi tabel, edit buku, dan hapus buku.
- **Manajemen Kategori & Pengguna:** Kelola kategori, aktivasi/nonaktif akun anggota, pengaturan *role* (khusus Superadmin), dan reset kata sandi siswa satu klik ke `12345`.
- **Log & Maintenance:** Pemantauan *Activity Logs*, *Visitor Logs*, serta fitur pembersihan file *session* dan *system logs* CI4.

---

## Teknologi & Aset Lokal (100% Offline-Ready)

Seluruh pustaka *frontend* disimpan secara lokal di `public/assets/` tanpa ketergantungan CDN internet:
- **Backend:** PHP 8.1+ (mendukung hingga PHP 8.6) & CodeIgniter 4.7
- **Database:** MariaDB / MySQL
- **Frontend UI:** Bootstrap 5.3.3 & Font Awesome 6.5.2 (termasuk Favicon SVG)
- **PDF & Flipbook Engine:** Mozilla PDF.js v4+ (`pdf.mjs` & `pdf.worker.mjs`) dan StPageFlip v2.0.7 (`page-flip.browser.js`)

---

## Struktur Direktori Utama

```text
perpus/
├── app/
│   ├── Config/             # Routes, Filters (RoleFilter), Pager
│   ├── Controllers/
│   │   ├── AdminDashboardController.php
│   │   ├── AuthController.php
│   │   ├── BookReaderController.php
│   │   ├── DownloadController.php
│   │   ├── HomeController.php
│   │   └── MemberDashboardController.php
│   ├── Database/
│   │   ├── Migrations/     # users, categories, books, reading_logs, bookmarks, system_logs
│   │   └── Seeds/          # SuperAdminSeeder
│   ├── Models/             # BookModel, dll.
│   └── Views/
│       ├── admin/          # Layouts, sidebar, modal edit, dan modular tabs
│       ├── home/           # Katalog utama, detail buku, & partial book_grid
│       ├── member/         # Dashboard siswa/umum
│       └── reader/         # Tampilan Flipbook Reader
├── public/
│   ├── assets/
│   │   ├── audio/          # page-flip.mp3 (opsional, ada fallback Web Audio API)
│   │   ├── css/            # bootstrap.min.css, glass-theme.css, flipbook.css, admin-dashboard.css
│   │   ├── js/             # bootstrap.bundle.min.js, flipbook-reader.js, admin-dashboard.js
│   │   └── vendor/         # fontawesome/, pdfjs/ (.mjs), page-flip/
│   └── uploads/
│       └── covers/         # Gambar sampul buku publik
└── writable/
    └── uploads/
        └── books/          # Penyimpanan aman file PDF asli (di luar akses publik langsung)




Panduan Instalasi di Server Lokal Debian
1. Kebutuhan Sistem

Pastikan paket berikut sudah terpasang di server Debian:

    Apache2 (dengan mod_rewrite) atau Nginx

    PHP 8.1+ dengan ekstensi: php-intl, php-mbstring, php-json, php-mysql, php-gd, php-xml, php-curl, php-iconv

    MariaDB / MySQL Server

    Composer

2. Konfigurasi Environment (.env)

Salin file env menjadi .env, lalu sesuaikan pengaturan database, environment, dan kredensial Superadmin:
Code snippet

CI_ENVIRONMENT = production

app.baseURL = 'http://localhost'

database.default.hostname = localhost
database.default.database = db_perpustakaan
database.default.username = root
database.default.password = password_db_anda
database.default.DBDriver = MySQLi

# Kredensial Awal Superadmin
SUPERADMIN_NAME = "Super Administrator"
SUPERADMIN_USERNAME = "superadmin"
SUPERADMIN_PASSWORD = "PasswordKuatServerLokal2026!"

3. Migrasi Database & Seeder Superadmin

Jalankan perintah berikut di direktori utama proyek:
Bash

composer install --no-dev
php spark migrate
php spark db:seed SuperAdminSeeder

4. Pengaturan Folder & Hak Akses (Permissions)

Buat direktori penyimpanan buku dan sampul, lalu berikan hak akses kepada user web server Debian (www-data):
Bash

mkdir -p writable/uploads/books public/uploads/covers
chown -R www-data:www-data writable public/uploads public/assets
chmod -R 775 writable public/uploads

5. Konfigurasi Web Server & PHP (php.ini)

    Dukungan ES Module (.mjs): Pastikan web server mengenali ekstensi .mjs agar PDF.js berjalan lancar:

        Apache (public/.htaccess): Tambahkan AddType application/javascript .mjs

        Nginx (/etc/nginx/mime.types): Tambahkan mjs pada tipe application/javascript

    Batas Ukuran Unggahan PDF (/etc/php/8.x/apache2/php.ini atau fpm/php.ini):
    Ini, TOML

    upload_max_filesize = 64M
    post_max_size = 64M
    memory_limit = 256M

    Domain Lokal (http://perpus.local) via Avahi mDNS (Opsional):
    Bash

    sudo apt update && sudo apt install avahi-daemon -y
    sudo hostnamectl set-hostname perpus
    sudo systemctl restart avahi-daemon apache2
