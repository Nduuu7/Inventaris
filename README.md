# Aplikasi Inventaris USK (Asset Inventory Management System)

Aplikasi **Inventaris USK** adalah sistem informasi manajemen inventarisasi barang/aset berbasis web yang dibangun menggunakan framework **Laravel 8.x** dan template admin **AdminLTE 3**. Aplikasi ini dirancang untuk memudahkan pencatatan, peminjaman, pengembalian, dan pelaporan aset secara terstruktur.

---

## 🚀 Fitur Utama

1. **Autentikasi & Otorisasi Pengguna (Multi-level):**
   * **Administrator (Level 1):** Hak akses penuh untuk mengelola pengguna (Petugas & Pegawai), data master barang, inventaris, transaksi peminjaman/pengembalian, serta mencetak laporan.
   * **Operator (Level 2):** Mengelola transaksi peminjaman dan pengembalian barang.
   * **Kepala Gudang (Level 3):** Memvalidasi permohonan peminjaman barang dan mencetak laporan inventaris.
2. **Manajemen Data Master (CRUD):**
   * **Petugas (User):** Pengelolaan akun pengguna bersistem level.
   * **Pegawai:** Pengelolaan data pegawai yang berhak meminjam barang.
   * **Ruangan:** Pengelolaan lokasi penyimpanan barang inventaris.
   * **Jenis Barang:** Pengelompokan tipe barang.
3. **Manajemen Inventaris:**
   * Pencatatan detail aset (kondisi, jumlah total, tanggal registrasi, ruangan, dan kode unik).
4. **Alur Transaksi Barang:**
   * **Peminjaman:** Pencatatan tanggal pinjam, batas kembali, jumlah barang, serta status persetujuan.
   * **Validasi Peminjaman:** Fitur khusus Kepala Gudang untuk menyetujui atau menolak permohonan pinjam.
   * **Pengembalian:** Pencatatan tanggal pengembalian aktual dan pembaruan stok otomatis.
5. **Pencetakan Laporan:**
   * Halaman rekap laporan peminjaman dan pengembalian untuk kebutuhan arsip dan monitoring.

---

## 🛠️ Spesifikasi Teknologi

* **Framework Utama:** Laravel v8.83.29
* **Bahasa Pemrograman:** PHP v7.3 s/d v8.2+
* **Basis Data:** MySQL / MariaDB
* **Desain UI:** AdminLTE v3 (Bootstrap 4, jQuery, FontAwesome)

---

## 💻 Panduan Instalasi Lokal

Ikuti langkah-langkah di bawah ini untuk menjalankan proyek ini di lingkungan lokal Anda (misal menggunakan XAMPP/Laragon):

### 1. Persiapan Repository
Buka terminal Anda, lalu kloning repository ini atau salin ke folder server Anda (misal `C:\xampp\htdocs\inventarisUSK`):
```bash
git clone <url-repository-anda>
cd inventarisUSK
```

### 2. Instalasi Dependensi PHP
Unduh paket dependensi composer yang dibutuhkan oleh proyek:
```bash
composer install
```

### 3. Konfigurasi Lingkungan (`.env`)
Salin file `.env.example` menjadi `.env`:
```bash
copy .env.example .env
```
Buka file `.env` yang baru dibuat dan sesuaikan konfigurasi database Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventaris_usk  # Sesuaikan dengan nama database Anda
DB_USERNAME=root            # Username database Anda
DB_PASSWORD=                # Password database Anda (kosongkan jika menggunakan default XAMPP)
```

### 4. Membuat Kunci Enkripsi Aplikasi
Jalankan perintah berikut untuk menggenerasi `APP_KEY` baru di file `.env`:
```bash
php artisan key:generate
```

### 5. Migrasi & Seeding Database
Buat database baru di MySQL dengan nama yang sesuai di konfigurasi `.env` Anda (misal: `inventaris_usk`). Setelah database dibuat, jalankan perintah migrasi beserta data awal (seeders):
```bash
php artisan migrate --seed
```
*Perintah ini akan membuat semua tabel database yang diperlukan dan memasukkan data default seperti tipe level user, status peminjaman, ruangan, serta akun administrator pertama.*

### 6. Menjalankan Aplikasi
Jalankan server lokal Laravel menggunakan artisan CLI:
```bash
php artisan serve
```
Aplikasi Anda sekarang dapat diakses melalui browser di alamat [http://127.0.0.1:8000](http://127.0.0.1:8000).

### 7. Integrasi IDE Helper (Opsional - Untuk Pengembangan)
Proyek ini dilengkapi dengan `laravel-ide-helper` untuk mempermudah autocompletion rute, model, dan view di editor Anda (seperti VS Code atau PHPStorm). Jika Anda ingin menggenerasi berkas helper lokal, jalankan perintah berikut:
```bash
php artisan ide-helper:generate
php artisan ide-helper:models -N
php artisan ide-helper:meta
```

---

## 🔐 Akun Default untuk Login Pengujian

Setelah database berhasil di-seed, Anda dapat masuk menggunakan akun administrator default berikut ini:

* **Email:** `admin@inventaris.com`
* **Password:** `password`
* **Level Akses:** Administrator (Level 1)

---

## 📋 Syarat Penggunaan (Terms of Use)

Untuk menjaga keamanan, akurasi data, dan ketertiban administrasi aset, pengguna sistem **Inventaris USK** wajib mematuhi ketentuan berikut:

1. **Kepatuhan Hak Akses:** Pengguna hanya diperbolehkan mengakses fitur dan data yang sesuai dengan level akun masing-masing (Administrator, Operator, atau Kepala Gudang).
2. **Kerahasiaan Kredensial:** Setiap pengguna bertanggung jawab penuh atas keamanan akunnya. Akun administrator default (`admin@inventaris.com`) wajib segera diganti kata sandinya setelah instalasi pertama di lingkungan produksi.
3. **Validitas Data Transaksi:** Input data peminjaman barang harus sesuai dengan kondisi nyata, termasuk jumlah barang dan estimasi tanggal kembali yang rasional.
4. **Verifikasi Pengembalian:** Setiap barang yang telah dikembalikan oleh pegawai wajib diverifikasi oleh Operator melalui sistem agar stok inventaris terhitung kembali dengan benar.
5. **Tanggung Jawab Kerusakan:** Kondisi barang saat dipinjam dan dikembalikan harus dilaporkan secara jujur untuk memudahkan pelacakan status aset (Baik/Rusak).
