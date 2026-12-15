# Sistem Informasi Bengkel Kendaraan

Aplikasi berbasis web untuk membantu pengelolaan operasional bengkel kendaraan, mulai dari data pelanggan hingga transaksi servis dan laporan.

## 📌 Tentang Project

Sistem Informasi Bengkel Kendaraan merupakan aplikasi web yang dibangun menggunakan Laravel dan SQLite. Aplikasi ini dirancang untuk mempermudah pengelolaan data dan aktivitas administrasi bengkel.

## ✨ Fitur Utama

- **Dashboard** — Menampilkan ringkasan informasi bengkel.
- **Login Admin** — Autentikasi untuk mengakses sistem.
- **Data Pelanggan** — Menambah, melihat, mengubah, dan menghapus data pelanggan.
- **Data Kendaraan** — Mengelola informasi kendaraan pelanggan.
- **Data Mekanik** — Mengelola data dan spesialisasi mekanik.
- **Data Servis** — Mengelola keluhan dan layanan servis kendaraan.
- **Transaksi** — Mengelola transaksi pembayaran servis.
- **Laporan** — Menampilkan laporan bengkel berdasarkan rentang tanggal.

## 🛠️ Teknologi

- PHP
- Laravel 12
- SQLite
- Bootstrap 5
- HTML
- CSS
- JavaScript

## 💻 Persyaratan

- PHP 8.2 atau lebih baru
- Composer
- Node.js dan NPM (jika diperlukan untuk pengembangan aset)
- Git

## 🚀 Cara Instalasi

1. Clone repository:

   ```bash
   git clone https://github.com/padji278-del/sistem-informasi-bengkel.git
   ```

2. Masuk ke folder project:

   ```bash
   cd sistem-informasi-bengkel
   ```

3. Install dependency:

   ```bash
   composer install
   ```

4. Salin file konfigurasi:

   ```bash
   copy .env.example .env
   ```

5. Buat application key:

   ```bash
   php artisan key:generate
   ```

6. Buat file database SQLite jika belum tersedia:

   ```powershell
   New-Item database/database.sqlite -ItemType File
   ```

7. Atur konfigurasi database pada file `.env`:

   ```env
   DB_CONNECTION=sqlite
   ```

8. Jalankan migration:

   ```bash
   php artisan migrate
   ```

9. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

10. Buka browser:

   ```text
   http://127.0.0.1:8000
   ```

## 📸 Screenshot Aplikasi

Dokumentasi tampilan aplikasi tersedia di folder:

```text
Screenshot Project/
```

## 👨‍💻 Developer

**GitHub:** [padji278-del](https://github.com/padji278-del)

**Repository:** [Sistem Informasi Bengkel Kendaraan](https://github.com/padji278-del/sistem-informasi-bengkel)

## 📄 Lisensi

Project ini dibuat untuk keperluan pembelajaran dan pengembangan Sistem Informasi Bengkel Kendaraan.
## 🔑 Akun Demo

Gunakan akun berikut untuk mencoba fitur aplikasi:

| Keterangan | Informasi |
|---|---|
| Nama | Admin Bengkel |
| Email | admin@localhost.com |
| Password | @dmin#123 |

## ▶️ Menjalankan Aplikasi

Setelah instalasi dependency dan konfigurasi database SQLite selesai, jalankan:

```bash
php artisan migrate --seed
php artisan serve
```

Buka aplikasi melalui:

```text
http://127.0.0.1:8000
```

Login menggunakan akun demo di atas.