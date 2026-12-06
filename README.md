# Sistem Aplikasi Resep Dokter Yang Terhubung Ke Stok Obat

## Deskripsi Proyek

Sistem Aplikasi Resep Dokter Yang Terhubung Ke Stok Obat merupakan aplikasi berbasis web yang dikembangkan untuk mengintegrasikan proses pemeriksaan pasien, pembuatan resep dokter, pengelolaan persediaan obat, dan penyampaian informasi resep kepada pasien.

Aplikasi ini memiliki tiga aktor utama, yaitu Dokter, Farmasi, dan Pasien.

## Aktor dan Fitur

### 1. Dokter
- Melihat dashboard dokter.
- Melihat dan mencari data pasien.
- Mencatat hasil pemeriksaan pasien.
- Membuat resep berdasarkan hasil pemeriksaan.
- Melihat riwayat pemeriksaan.

### 2. Farmasi
- Melihat dashboard farmasi.
- Mengelola data obat.
- Mencatat stok masuk.
- Mengelola batch obat.
- Memproses stok keluar.
- Melihat riwayat mutasi stok.
- Melihat dan memproses resep masuk.
- Mengelola persediaan dengan metode FEFO.

### 3. Pasien
- Melihat dashboard pasien.
- Melihat resep yang diterbitkan dokter.
- Melihat informasi obat.
- Melihat riwayat pengobatan.

## Teknologi

- PHP 8.2
- Laravel 12
- MySQL (sesuaikan dengan DBMS aktual)
- HTML
- CSS
- JavaScript
- Blade Template

## Instalasi

1. Clone repository:

   `git clone https://github.com/mrrd006/resep-dokter.git`

2. Masuk ke direktori proyek:

   `cd resep-dokter`

3. Instal dependensi:

   `composer install`

4. Salin `.env.example` menjadi `.env`.

5. Atur konfigurasi database pada file `.env`.

6. Buat application key:

   `php artisan key:generate`

7. Jalankan migrasi:

   `php artisan migrate`

8. Jalankan aplikasi:

   `php artisan serve`

## Pengembang

Proyek ini dikembangkan sebagai penyelesaian challenge pengembangan aplikasi dari HR Magang Hub.
