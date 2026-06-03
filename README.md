# EverWear — Circular Fashion Marketplace

Aplikasi web ekonomi fashion sirkular: jual-beli pakaian preloved, sewa pakaian, dan daur ulang pakaian dengan sistem poin & dompet digital.

Dibangun dengan **Laravel 12** dan **MySQL**. Proyek ini merupakan migrasi dari aplikasi native PHP ke arsitektur MVC Laravel.

## Fitur Utama
EverWear memiliki tiga layanan inti:

- **🛍️ EverStyle** — Marketplace jual-beli pakaian preloved dengan filter kategori, kondisi, rentang harga, pencarian, dan pengurutan.
- **👘 EverRent** — Penyewaan pakaian per hari untuk acara formal seperti wisuda atau pesta.
- **♻️ EverCare** — Pengajuan daur ulang pakaian tak layak jual, lengkap dengan penjadwalan penjemputan dan reward EverPoints.

Fitur pendukung:
- Autentikasi pengguna (login & registrasi)
- Dashboard dengan statistik akun dan rekomendasi produk
- Halaman detail produk dengan sistem ulasan & rating
- Keranjang belanja dan Wardrobe (daftar favorit)
- Checkout dengan **5 metode pembayaran**: Saldo Dompet, Transfer Bank (Virtual Account), E-Wallet, QRIS, dan COD
- Riwayat pesanan dengan **tracking pengiriman** (diproses → dikemas → dikirim → diterima)
- Jual pakaian dengan **upload foto** dan simulasi verifikasi kurator
- Sistem **EverPoints** (poin reward dari transaksi & daur ulang)
- Dompet digital dengan saldo
- Manajemen profil dan alamat pengiriman
- Notifikasi aktivitas akun

## Teknologi
- Framework     : Laravel 12
- Bahasa        : PHP 8.2+
- Database      : MySQL
- Frontend      : Blade Templates, CSS murni
- Server        : XAMPP


## 🚀 Cara Menjalankan (Lokal)
Ikuti langkah berikut untuk menjalankan proyek di komputer.
### 1. Clone repository
```bash
git clone https://github.com/ssknfarr/Projek-PAW.git
cd Projek-PAW
```
### 2. Install dependency Laravel
```bash
composer install
```
### 3. Siapkan file environment
```bash
copy .env.example .env
```
### 4. Generate application key
```bash
php artisan key:generate
```
### 5. Buat database
Nyalakan **MySQL** di XAMPP, lalu buka phpMyAdmin (http://localhost/phpmyadmin) dan buat database baru bernama:
```
everwear
```
### 6. Sesuaikan konfigurasi database
Buka file `.env`, pastikan bagian database seperti berikut (sesuaikan jika MySQL kamu memakai password):
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=everwear
DB_USERNAME=root
DB_PASSWORD=
```
### 7. Jalankan migrasi & data demo
```bash
php artisan migrate:fresh --seed
```
### 8. Jalankan server
```bash
php artisan serve
```
Buka browser ke: **http://127.0.0.1:8000**
---

## Akun Demo
- putri@everwear.id     : password
- rangga@everwear.id    : password

##  Struktur Proyek
app/
├── Http/Controllers/   # Logika tiap halaman (Auth, Catalog, Cart, Checkout, dll)
├── Models/             # Model database (User, Item, Order, dll)
└── Support/            # Helper kustom (rupiah, notifikasi, dll)

database/
├── migrations/         # Struktur tabel database
└── seeders/            # Data demo

resources/views/
├── auth/               # Halaman login & register
├── layouts/            # Kerangka tampilan (navbar, footer)
└── pages/              # Halaman aplikasi

public/
├── assets/             # CSS, gambar, JavaScript
└── uploads/            # Foto produk yang diunggah pengguna

routes/
└── web.php             # Definisi semua rute aplikasi

##  Catatan

- Metode pembayaran Transfer Bank, E-Wallet, dan QRIS bersifat **simulasi** (tidak ada transaksi uang nyata).
- Verifikasi produk oleh kurator juga **simulasi** — terdapat tombol untuk menyetujui produk secara manual agar alur dapat dicoba langsung.
- Folder `vendor/` dan file `.env` sengaja tidak diunggah ke repository (sesuai praktik standar Laravel). Keduanya dihasilkan otomatis melalui langkah instalasi di atas.