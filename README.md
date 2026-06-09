# Keuangan UNISSULA

Aplikasi administrasi keuangan berbasis Laravel untuk pengelolaan transaksi, akun kas, kategori transaksi, saldo awal, laporan bulanan, dan manajemen pengguna.

Dokumen ini dibuat supaya orang yang belum terlalu paham coding bisa menjalankan project ini langkah demi langkah tanpa bingung.

## Yang Harus Ada di Laptop

Sebelum mulai, pastikan laptop sudah punya:

- PHP 8.3 atau lebih baru
- Composer
- Node.js LTS dan npm
- MySQL
- Git

Kalau pakai Windows, cara paling mudah biasanya lewat XAMPP, Laragon, atau stack lain yang sudah ada MySQL-nya.

## Gambaran Singkat

Project ini memakai:

- Laravel untuk backend
- MySQL untuk database
- Vite untuk asset frontend

File `.env` di repo ini sudah disiapkan untuk MySQL dengan database `keuangan_db`.

## Langkah Setup Dari Nol

### 1. Masuk ke folder project

Setelah repo di-clone, buka terminal lalu masuk ke folder project:

```bash
cd keuanganAli
```

### 2. Install dependency PHP

Jalankan:

```bash
composer install
```

Tunggu sampai selesai.

### 3. Pastikan file environment ada

Kalau file `.env` belum ada, copy dari `.env.example`:

```bash
cp .env.example .env
```

Kalau file `.env` sudah ada, tidak perlu dibuat lagi.

### 4. Buat database MySQL

Buka MySQL lalu buat database dengan nama:

```sql
CREATE DATABASE keuangan_db;
```

Kalau pakai phpMyAdmin, tinggal buat database baru dengan nama `keuangan_db`.

### 5. Cek isi `.env`

Pastikan bagian database seperti ini:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=keuangan_db
DB_USERNAME=root
DB_PASSWORD=
```

Kalau MySQL di laptop temanmu pakai username atau password yang berbeda, sesuaikan bagian itu.

### 6. Generate application key

Jalankan:

```bash
php artisan key:generate
```

### 7. Buat tabel database

Setelah database siap, jalankan migration:

```bash
php artisan migrate
```

Kalau ingin langsung isi data awal bawaan aplikasi, jalankan:

```bash
php artisan migrate --seed
```

### 8. Install dependency frontend

Jalankan:

```bash
npm install
```

### 9. Build asset frontend

Jalankan sekali untuk memastikan frontend siap:

```bash
npm run build
```

## Cara Menjalankan Aplikasi

Setelah setup selesai, jalankan aplikasi dengan dua terminal:

Terminal 1:

```bash
php artisan serve
```

Terminal 2:

```bash
npm run dev
```

Kalau ingin menjalankan semua sekaligus, bisa pakai:

```bash
composer run dev
```

## Login Awal

Kalau sudah menjalankan `php artisan migrate --seed`, akun bawaan yang bisa dipakai adalah:

- Admin Sistem: `admin@organisasi.local`
- Bendahara: `bendahara@organisasi.local`
- Manajer Inti: `manajer@organisasi.local`

Password semua akun di atas:

```text
password123
```

## Kalau Muncul Error

Kalau aplikasi belum jalan, cek poin ini satu per satu:

1. Pastikan MySQL sedang aktif.
2. Pastikan database `keuangan_db` sudah dibuat.
3. Pastikan isi `.env` sudah benar.
4. Jalankan `php artisan config:clear` kalau sudah mengubah `.env`.
5. Jalankan ulang `php artisan migrate --seed` kalau tabel belum terbentuk atau data awal belum masuk.
6. Jalankan ulang `npm install` dan `npm run build` kalau tampilan error atau asset tidak muncul.

## Catatan Keamanan

Jangan pakai akun default untuk jangka panjang. Setelah berhasil login pertama kali, sebaiknya ganti password dan sesuaikan data admin agar lebih aman.
