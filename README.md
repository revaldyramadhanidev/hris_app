
# HRIS APP - Human Resource Information System

Aplikasi Human Resource Information System (HRIS) berbasis web untuk membantu pengelolaan sumber daya manusia dalam perusahaan.

## Fitur Utama

- Dashboard Superadmin, HRD, Manager, dan Karyawan
- Manajemen data karyawan
- Manajemen absensi
- Absensi menggunakan QR Code
- Manajemen pengajuan dan persetujuan cuti
- Pengelolaan penggajian
- Laporan dan rekapitulasi
- Manajemen akun pengguna
- Notifikasi dan log aktivitas

## Teknologi

- PHP Native
- MySQL / MariaDB
- HTML
- CSS
- JavaScript
- Bootstrap
- SweetAlert

## Struktur Project

```text
hris_app/
├── assets/
├── config/
├── database/
│   ├── hris_db.sql
│   └── seed.sql
├── layouts/
├── pages/
├── proses/
├── index.php
├── login.php
└── setup_superadmin.php
```

## Persyaratan Sistem

- PHP 8.0 atau lebih baru
- MySQL atau MariaDB
- Apache Web Server
- XAMPP atau lingkungan server PHP yang setara

## Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/USERNAME/hris-app.git
```

Pindahkan folder project ke direktori web server, misalnya `htdocs` pada XAMPP.

### 2. Buat Database

Buka phpMyAdmin, kemudian buat database baru dengan nama:

```text
hris_db
```

### 3. Import Struktur Database

Pilih database `hris_db`, lalu import file:

```text
database/hris_db.sql
```

### 4. Import Data Master

Masih pada database yang sama, import:

```text
database/seed.sql
```

### 5. Konfigurasi Database

Salin file:

```text
config/koneksi.example.php
```

Menjadi:

```text
config/koneksi.php
```

Sesuaikan konfigurasi database dengan lingkungan lokal.

### 6. Buat Akun Superadmin

Buka:

```text
http://localhost/hris_app_github/setup_superadmin.php
```

Buat akun administrator pertama.

### 7. Login

Buka:

```text
http://localhost/hris_app_github/login.php
```

Login menggunakan username atau email dan password yang telah dibuat.

**Penting:** Setelah instalasi berhasil, hapus atau nonaktifkan `setup_superadmin.php` pada server publik.

## Keamanan

- Password akun baru disimpan menggunakan password hashing.
- Query database menggunakan prepared statements pada proses autentikasi.
- Konfigurasi database lokal tidak disertakan dalam repository.
- Data pengguna dan transaksi tidak disertakan dalam database awal.

## Catatan

Project ini dikembangkan sebagai project portfolio dan pembelajaran pengembangan aplikasi web HRIS.
