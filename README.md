# Sistem Informasi Manajemen Penjualan Konsinyasi UMKM

Aplikasi web berbasis **Laravel 12** untuk membantu pelaku UMKM mengelola siklus penjualan titip jual (**konsinyasi**) ke mitra warung/toko secara terstruktur—mulai dari pencatatan stok keluar, rekap retur (layak jual & rusak), perhitungan bagi hasil otomatis, hingga pembuatan nota PDF dan notifikasi tagihan melalui WhatsApp.

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-CDN-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)

---

## Fitur Utama

- **Dashboard Utama & Pengingat Jatuh Tempo**
  - 4 kartu ringkasan: *Mitra Aktif*, *Total Jenis Produk*, *Transaksi Belum Lunas*, dan *Total Laba Bersih Bulan Ini*.
  - Tabel *Pengingat Jatuh Tempo* untuk transaksi yang melewati atau mendekati jatuh tempo (≤ 3 hari) lengkap dengan tombol kirim pengingat ke WhatsApp.
- **Master Mitra Toko**
  - CRUD mitra warung/toko dengan pencarian nama toko.
  - Mendukung 2 skema komisi: **Selisih Harga** (`Harga Jual - Harga Titip`) dan **Persentase** (`% dari Omzet Kotor`).
  - Normalisasi otomatis nomor WhatsApp (`08...` menjadi `628...`) dan tombol pintasan chat WhatsApp.
  - Proteksi penghapusan jika mitra sudah memiliki riwayat transaksi penitipan.
- **Master Produk & Manajemen Stok**
  - CRUD produk dengan validasi hierarki harga (`Harga Jual >= Harga Titip > Harga Modal`).
  - Indikator badge merah otomatis jika `stok_gudang < 10`.
  - Fitur modal cepat **Tambah Stok Produksi** langsung dari halaman daftar produk.
- **Transaksi Penitipan Barang**
  - Form input multi-produk dinamis dengan informasi sisa stok gudang secara langsung.
  - Penomoran otomatis `KSY-YYYYMMDD-XXX`, penyimpanan *snapshot harga* pada `detail_titip`, serta pemotongan stok gudang atomik menggunakan `DB::transaction()` dan `lockForUpdate()`.
- **Proses Penagihan & Rekap Retur**
  - Kalkulasi **real-time** di layar (Qty Laku, Subtotal Tagihan, Total Setoran Mitra, Total Komisi Mitra, dan Estimasi Laba Bersih) saat mengisi *Retur Layak* dan *Retur Rusak*.
  - Validasi ulang & perhitungan final di backend: hanya *Retur Layak* yang dikembalikan ke `stok_gudang`, sedangkan *Retur Rusak* dihitung sebagai kerugian modal.
- **Cetak Nota PDF & Kirim WhatsApp**
  - **Nota Penitipan Barang (PDF)** untuk transaksi berstatus *Dititipkan*.
  - **Nota Rekapitulasi & Pelunasan Konsinyasi (PDF)** untuk transaksi berstatus *Lunas*.
  - Tombol **Kirim Rincian ke WhatsApp** (`wa.me`) dengan format pesan rincian barang laku, retur, dan total setoran.
- **Laporan Konsinyasi**
  - Filter berdasarkan rentang tanggal pelunasan dan mitra toko tertentu.
  - Menampilkan akumulasi *Total Setoran Mitra*, *Total Kerugian Retur Rusak*, dan *Total Laba Bersih UMKM* beserta fitur **Cetak Laporan PDF**.

---

## Tech Stack

- **Backend:** PHP 8.2+, Laravel 12
- **Database:** MySQL (Laragon / lokal)
- **Frontend:** Laravel Blade, Tailwind CSS, Vanilla JavaScript
- **PDF Generator:** `barryvdh/laravel-dompdf`
- **Testing:** PHPUnit (Feature Tests)

---

## Struktur Database

- `users` — Akun admin pengelola sistem
- `mitra_toko` — Data warung/toko mitra, nomor WA, dan skema komisi
- `produk` — Master produk makanan ringan, harga modal/titip/jual, dan `stok_gudang`
- `transaksi_titip` — Header transaksi penitipan, tanggal jatuh tempo, status tagihan, dan ringkasan pelunasan
- `detail_titip` — Rincian item titip, *snapshot harga*, data retur, dan subtotal bagi hasil

---

## Instalasi Lokal

1. **Clone repositori**
   ```bash
   git clone https://github.com/FAIZ-ADI-PRANAWA/konsinyasi-umkm.git
   cd konsinyasi-umkm
   ```

2. **Install dependensi PHP**
   ```bash
   composer install
   ```

3. **Konfigurasi file `.env`**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database MySQL, zona waktu, dan locale pada `.env`:
   ```env
   APP_TIMEZONE=Asia/Jakarta
   APP_LOCALE=id

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=konsinyasi_umkm
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Buat database & jalankan migrasi + seeder**
   Pastikan database `konsinyasi_umkm` sudah dibuat di MySQL, lalu jalankan:
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui browser di `http://127.0.0.1:8000`.

---

## Akun Demo (Seeder)

| Peran | Email | Password |
| :--- | :--- | :--- |
| Admin UMKM | `admin@umkm.test` | `password` |

Seeder juga menyertakan 3 data contoh `mitra_toko` (skema *Selisih Harga* & *Persentase*) dan 4 data contoh `produk` makanan ringan UMKM.

---

## Pengujian Otomatis

Jalankan Feature Tests untuk memverifikasi logika bisnis (normalisasi WA, validasi harga, pemotongan/pemulihan stok, perhitungan bagi hasil, PDF, dan laporan):

```bash
php artisan test tests/Feature/MasterDataTest.php tests/Feature/TransaksiTitipTest.php tests/Feature/PenagihanReturTest.php tests/Feature/PelaporanNotifikasiTest.php
```
