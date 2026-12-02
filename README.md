# ZuraBooks — Sistem Informasi Katalog dan Pengelolaan Koleksi Buku

ZuraBooks adalah aplikasi web katalog dan pengelolaan koleksi buku perpustakaan yang dibangun menggunakan **Laravel 13**. Aplikasi ini memungkinkan pengunjung melihat dan mencari informasi koleksi buku, sementara Admin dapat mengelola data buku dan kategori melalui halaman administrasi.

## Fitur

- **Pengunjung** — melihat katalog buku, mencari buku berdasarkan judul atau nama penulis, dan melihat detail informasi buku.
- **Admin** — mengelola data buku dan kategori, termasuk menambahkan, mengubah, dan menghapus data.
- **Manajemen Sampul** — mengunggah dan menyimpan gambar sampul buku.
- **RESTful API** — menyediakan akses data buku dalam format JSON, dilengkapi pencarian, filter kategori, dan pagination.

## Teknologi

Laravel 13 · PHP 8.3+ · MySQL 8 · Blade · JavaScript · Vite · Eloquent ORM · Laravel Sanctum (persiapan autentikasi API).

## Persyaratan

- PHP 8.3+ dengan ekstensi `bcmath`, `ctype`, `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, dan `xml`.
- Composer 2.
- Node.js dan npm.
- MySQL 8.
- Git.

---

## Instalasi

### 1. Clone repositori

```bash
git clone https://github.com/Prazaa/ZuraBooks.git
cd ZuraBooks
```

### 2. Pasang dependensi PHP

```bash
composer install
```

### 3. Siapkan environment

Pada Windows PowerShell:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

### 4. Siapkan database

**MySQL lokal**

Buat database dan akun MySQL khusus untuk ZuraBooks:

```sql
CREATE DATABASE zurabooks CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE USER 'zurabooks'@'127.0.0.1' IDENTIFIED BY 'zurabooks123';

GRANT ALL PRIVILEGES ON zurabooks.* TO 'zurabooks'@'127.0.0.1';

FLUSH PRIVILEGES;
```

> Kredensial di atas hanya contoh untuk pengembangan lokal. Ganti kata sandi sesuai kebutuhan dan jangan gunakan kredensial contoh untuk server produksi.

### 5. Sesuaikan `.env`

Sesuaikan konfigurasi database pada file `.env`:

```dotenv
APP_NAME=ZuraBooks
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=zurabooks
DB_USERNAME=zurabooks
DB_PASSWORD=zurabooks123

ADMIN_EMAIL=admin@gmail.com
ADMIN_PASSWORD=admin123
```

Jika menggunakan akun MySQL atau password yang berbeda, sesuaikan nilainya dengan konfigurasi yang dibuat pada langkah sebelumnya.

### 6. Migrasi database

Jalankan migrasi untuk membuat tabel-tabel yang dibutuhkan aplikasi:

```bash
php artisan migrate --seed
```

Untuk mereset seluruh data (menghapus semua tabel lalu membuat ulang):

```bash
php artisan migrate:fresh --seed
```

### 7. Siapkan penyimpanan file publik

Buat symbolic link agar gambar sampul buku yang tersimpan pada storage dapat diakses melalui aplikasi:

```bash
php artisan storage:link
```

### 8. Pasang dependensi frontend dan build aset

```bash
npm install
npm run build
```

### 9. Jalankan aplikasi

```bash
php artisan serve
```

Buka **http://127.0.0.1:8000** di peramban.

Untuk mode pengembangan dengan hot reload, jalankan `npm run dev` di terminal terpisah.

### Masalah umum

| Gejala | Solusi |
|---|---|
| `could not find driver` | Aktifkan ekstensi `pdo_mysql` pada konfigurasi PHP. |
| `Connection refused` | Pastikan MySQL sudah berjalan dan konfigurasi database pada `.env` sudah benar. |
| `Access denied for user` | Periksa username, password, dan hak akses akun MySQL. |
| `Vite manifest not found` | Jalankan `npm install` dan `npm run build`. |
| Gambar sampul tidak tampil | Jalankan `php artisan storage:link`. |
| `419 Page Expired` | Pastikan `APP_KEY` sudah terisi, kemudian muat ulang halaman. |
| Database tidak ditemukan | Pastikan database `zurabooks` sudah dibuat sebelum menjalankan migrasi. |

---

## Akun Demo

Dibuat otomatis oleh `PenggunaSeeder`:

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | `admin@gmail.com` | `admin123` |


## Pengujian

Menjalankan pengujian aplikasi menggunakan PHPUnit melalui perintah:

```bash
php artisan test
```



## Keamanan

- Halaman administrasi dilindungi menggunakan autentikasi.
- Password pengguna disimpan menggunakan mekanisme hashing Laravel.
- Konfigurasi aplikasi dan kredensial database disimpan dalam file `.env`.
- File `.env` tidak boleh diunggah ke repositori publik.
- API daftar dan detail buku saat ini dapat diakses secara publik tanpa token autentikasi.
- Laravel Sanctum telah dipasang sebagai persiapan pengembangan autentikasi berbasis token untuk API.

## Pengembang

**Maulana Praza Karyuda**

GitHub: [@Prazaa](https://github.com/Prazaa)

Repository: [Prazaa/ZuraBooks](https://github.com/Prazaa/ZuraBooks)