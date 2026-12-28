# DANAWISE

**Sistem Informasi Pencatatan dan Pengelolaan Keuangan Pribadi Berbasis Web Menggunakan Laravel**

DANAWISE merupakan aplikasi berbasis web yang dirancang untuk membantu pengguna mencatat, mengelola, dan memantau kondisi keuangan pribadi secara lebih terstruktur.

## Fitur Utama

- **Dashboard:** Menampilkan ringkasan pemasukan, pengeluaran, dan saldo.
- **Manajemen Kategori:** Mengelola kategori pemasukan dan pengeluaran.
- **Manajemen Transaksi:** Mencatat, mengubah, dan menghapus transaksi keuangan.
- **Manajemen Anggaran:** Mengatur anggaran keuangan.
- **Laporan Keuangan:** Menampilkan laporan berdasarkan periode tertentu.
- **Ekspor Laporan:** Mengunduh laporan dalam format PDF dan Excel.
- **Autentikasi:** Fitur login dan pengelolaan akun pengguna.

## Teknologi yang Digunakan

- Laravel 12
- PHP 8.2
- MySQL
- Bootstrap 5.3.3
- Bootstrap Icons
- JavaScript
- DomPDF
- Laravel Excel

## Persyaratan Sistem

- PHP 8.2 atau lebih baru
- Composer
- Node.js dan NPM
- MySQL
- Web browser

## Instalasi

1. Clone repository:

   ```bash
   git clone https://github.com/sopiaariska3/danawise.git
   ```

2. Masuk ke folder project:

   ```bash
   cd danawise
   ```

3. Instal dependensi:

   ```bash
   composer install
   npm install
   ```

4. Salin file konfigurasi:

   ```bash
   copy .env.example .env
   ```

5. Buat application key:

   ```bash
   php artisan key:generate
   ```

6. Atur konfigurasi database pada file `.env`.

7. Jalankan migrasi:

   ```bash
   php artisan migrate
   ```

8. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

9. Jalankan proses frontend pada terminal terpisah:

   ```bash
   npm run dev
   ```

Aplikasi dapat diakses melalui `http://127.0.0.1:8000`.

## Pengembang

**Sopia Ariska**

Program Studi Sistem Informasi

## Lisensi

Project ini dibuat untuk memenuhi tugas perkuliahan.