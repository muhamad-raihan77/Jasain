# 🛠️ Jasain - Platform Marketplace Jasa Layanan

**Jasain** adalah aplikasi web marketplace penyedia berbagai jasa layanan yang menghubungkan pelanggan (*customer*) dengan penyedia jasa (*provider/mitra*) serta dikelola secara terpusat oleh *administrator*.

---

## 🌟 Fitur Utama

### 👤 Customer (Pelanggan)
* 🔍 **Eksplorasi Layanan**: Pencarian dan filter layanan berdasarkan kategori.
* 📅 **Pemesanan Jasa (Booking)**: Form pemesanan dengan pemilihan tanggal & catatan kebutuhan.
* 📊 **Customer Dashboard**: Pantau status pesanan (Pending, Confirmed, Completed, Cancelled).
* 💳 **Pembayaran & Nota**: Proses konfirmasi pembayaran dan cetak nota transaksi.
* ⭐ **Review & Rating**: Memberikan ulasan dan penilaian bintang untuk layanan yang telah selesai.

### 💼 Provider (Penyedia Jasa)
* 📈 **Provider Dashboard**: Statistik layanan aktif, pesanan masuk, dan total pendapatan bulanan.
* 📦 **Manajemen Layanan**: Tambah, edit, hapus, dan atur status ketersediaan (*available / unavailable*).
* 📋 **Kelola Pesanan**: Konfirmasi atau ubah status pengerjaan pesanan pelanggan.
* 💰 **Riwayat Transaksi**: Laporan pendapatan dan unduh data transaksi.
* 🎫 **Bantuan / Support Ticket**: Kirim tiket bantuan dengan lampiran file yang aman.

### 🛡️ Administrator
* 🎛️ **Admin Dashboard**: Statistik lengkap (total pengguna, pendapatan, pengeluaran, pesanan aktif).
* 👥 **Manajemen Pengguna**: Kelola akun customer, provider, dan admin (aktif/nonaktif/reset password).
* 📂 **Manajemen Kategori & Layanan**: Tambah dan kelola kategori layanan marketplace.
* 💵 **Laporan Keuangan & Payroll**: Penggajian provider serta pelaporan arus kas berkala.

---

## 💻 Teknologi yang Digunakan

* **Backend**: PHP 7.4+ / PHP 8.x (Native dengan PDO)
* **Database**: MySQL / MariaDB
* **Frontend**: HTML5, Tailwind CSS, Vanilla CSS, FontAwesome 6, AOS (Animate On Scroll)
* **Keamanan**: PDO Prepared Statements, Bcrypt Password Hashing, MIME Validation, `.htaccess` Anti-Execution.

---

## 🚀 Panduan Instalasi Lokal (XAMPP)

### 1. Clone atau Unduh Source Code
Pindahkan folder project ke direktori `htdocs` XAMPP Anda:
```bash
c:\xampp\htdocs\Jasain
```

### 2. Impor Database
1. Nyalakan module **Apache** dan **MySQL** di XAMPP Control Panel.
2. Buka browser dan akses **[phpMyAdmin](http://localhost/phpmyadmin)**.
3. Buat database baru bernama `jasain` (atau import langsung file `jasain.sql`).
4. Klik tab **Import**, pilih file `jasain.sql` dari root project, lalu klik **Go / Kirim**.

### 3. Konfigurasi Database
File konfigurasi database berada di [includes/config.php](file:///c:/xampp/htdocs/Jasain/includes/config.php).
Jika konfigurasi MySQL Anda standar XAMPP (user: `root`, password: *(kosong)*, database: `jasain`), Anda tidak perlu mengubah apapun.

Template konfigurasi juga tersedia di [includes/config.example.php](file:///c:/xampp/htdocs/Jasain/includes/config.example.php).

### 4. Buka Aplikasi di Browser
Akses URL:
```
http://localhost/Jasain/
```

---

## 🔐 Akun Demo untuk Testing

Semua password akun bawaan demo adalah: **`admin123`** (atau sesuai username).

| Role | Username | Email | Password |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin` | `admin@jasain.com` | `admin123` |
| **Provider** | `provider1` | `provider@jasain.com` | `admin123` |
| **Customer** | `customer1` | `customer@jasain.com` | `admin123` |

---

## 🔒 Fitur Keamanan (Anti-Hacking & Anti-Malware)

Aplikasi ini telah diperbaiki dan dilengkapi proteksi keamanan:

1. **SQL Injection Prevention**: Seluruh query database menggunakan **PDO Prepared Statements** dengan parameter binding.
2. **Password Security**: Menggunakan algoritma hash **Bcrypt** (`PASSWORD_DEFAULT`), tidak ada password plain text.
3. **Anti-Malware & Web Shell Prevention**:
   - Direktori `uploads/` dilindungi file `.htaccess` yang mematikan eksekusi script PHP/CGI/Python/Shell.
   - Sistem upload tiket bantuan memvalidasi **MIME Type** asli melalui `finfo` dan whitelist ekstensi file (`jpg`, `jpeg`, `png`, `pdf`).
   - File yang diunggah otomatis diganti namanya menjadi hash unik acak (`random_bytes`).
4. **Security HTTP Headers**:
   - `X-Frame-Options: SAMEORIGIN` (mencegah Clickjacking)
   - `X-Content-Type-Options: nosniff` (mencegah MIME confusion attack)
   - `X-XSS-Protection: 1; mode=block` (mencegah Cross-Site Scripting)
5. **Git Protection**: File `.gitignore` mencegah file sensitif (`.env`, log server, upload pengguna) bocor ke repository publik.

---

## ℹ️ Catatan Mengenai Hosting di GitHub

> [!IMPORTANT]
> **GitHub Pages** hanya mendukung web **statis** (HTML, CSS, JavaScript) dan **TIDAK** bisa menjalankan backend PHP maupun database MySQL.
> 
> Untuk meng-onlinekan aplikasi **Jasain** (Fullstack PHP + MySQL), gunakan:
> 1. **cPanel / Cloud Hosting / VPS** (seperti Niagahoster, DomaiNesia, Hostinger, AWS, DigitalOcean, IdCloudHost)
> 2. **PaaS Gratis / Freemium** (seperti InfinityFree, Render / Railway dengan container, atau 000webhost)
> 
> Repository GitHub ini berfungsi untuk menyimpan, mendokumentasikan, dan mengelola *source code* proyek Anda secara rapi dan aman.

---

## 📁 Struktur Direktori

```text
Jasain/
├── .gitignore               # Konfigurasi file yang diabaikan Git
├── .htaccess                # Proteksi keamanan Apache & Header
├── README.md                # Dokumentasi proyek
├── jasain.sql               # Skema database MySQL + Seed data
├── index.php                # Halaman utama (Landing page)
├── about.php                # Halaman tentang kami
├── how-it-works.php         # Halaman panduan cara kerja
├── privacy.php              # Kebijakan privasi
├── terms.php                # Syarat & ketentuan
├── services.php             # Redirect katalog layanan
├── admin/                   # Modul & Dashboard Administrator
│   ├── actions/             # Handler AJAX/Form Admin
│   ├── components/          # Header & Sidebar Admin
│   └── *.php                # Halaman kelola user, pesanan, payroll, report
├── customer/                # Modul & Dashboard Pelanggan
│   ├── components/          # Header & Sidebar Customer
│   └── *.php                # Halaman pesanan, pembayaran, review
├── provider/                # Modul & Dashboard Penyedia Jasa
│   ├── actions/             # Handler AJAX/Form Provider (Upload aman)
│   ├── components/          # Header & Sidebar Provider
│   └── *.php                # Halaman kelola layanan, transaksi, support
├── includes/                # Konfigurasi database & fungsi helper
│   ├── config.php           # Konfigurasi aktif (PDO)
│   └── config.example.php   # Template konfigurasi untuk publik
├── services/                # Katalog layanan publik
│   ├── list.php             # Daftar dan filter layanan
│   └── detail.php           # Detail spesifik layanan
├── user/                    # Modul autentikasi
│   ├── login.php            # Form Login multi-role
│   ├── register.php         # Form Registrasi Customer & Provider
│   └── logout.php           # Proses logout & pembersihan session
└── uploads/                 # Direktori file upload (dilindungi .htaccess)
    └── support_tickets/     # Lampiran tiket bantuan
```

---

## 📄 Lisensi
Proyek ini dibuat untuk keperluan pembelajaran dan pengembangan aplikasi marketplace jasa.
