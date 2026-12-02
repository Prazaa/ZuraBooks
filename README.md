# ZuraBooks — Sistem Informasi Katalog dan Pengelolaan Koleksi Buku

ZuraBooks adalah aplikasi web katalog dan pengelolaan koleksi buku perpustakaan yang dibangun menggunakan **Laravel 13**. Pengunjung dapat melihat katalog, mencari buku, dan melihat detail koleksi. Admin dapat mengelola data buku dan kategori melalui halaman administrasi.

## Fitur

- **Pengunjung** — melihat katalog buku, mencari buku berdasarkan judul atau nama penulis, dan melihat detail informasi buku.
- **Admin** — mengelola data buku dan kategori, termasuk menambahkan, mengubah, dan menghapus data.
- **Manajemen Sampul** — mengunggah dan menyimpan gambar sampul buku.
- **RESTful API** — menyediakan akses data buku dalam format JSON, termasuk pencarian, filter kategori, pagination, dan operasi CRUD yang dilindungi token.

## Teknologi

Laravel 13 · PHP 8.3+ · MySQL 8 · Blade · JavaScript · Vite · Eloquent ORM · Laravel Sanctum.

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

CREATE USER 'zurabooks'@'127.0.0.1' IDENTIFIED BY 'GANTI_DENGAN_PASSWORD_KUAT';

GRANT ALL PRIVILEGES ON zurabooks.* TO 'zurabooks'@'127.0.0.1';

FLUSH PRIVILEGES;
```

> Kredensial di atas merupakan contoh untuk pengembangan lokal. Ganti password sesuai kebutuhan. Jangan gunakan password contoh atau kredensial pengembangan pada server produksi.

### 5. Sesuaikan `.env`

Sesuaikan konfigurasi database dan akun Admin pada file `.env`:

```dotenv
APP_NAME=ZuraBooks
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=zurabooks
DB_USERNAME=zurabooks
DB_PASSWORD=GANTI_DENGAN_PASSWORD_KUAT

ADMIN_EMAIL=admin@gmail.com
ADMIN_PASSWORD=GANTI_DENGAN_PASSWORD_ADMIN
```

Gunakan password yang sama dengan yang ditetapkan saat membuat akun MySQL. Tentukan password Admin sendiri melalui `ADMIN_PASSWORD`. Jangan menggunakan placeholder di atas sebagai password sebenarnya.

### 6. Migrasi database dan seed data awal

```bash
php artisan migrate --seed
```

Perintah tersebut menjalankan migrasi dan `DatabaseSeeder`, yang memanggil `CategorySeeder`, `AdminSeeder`, dan `BookSeeder`.

Untuk membuat ulang seluruh database dari awal:

```bash
php artisan migrate:fresh --seed
```

> **Peringatan:** `migrate:fresh` menghapus seluruh tabel beserta datanya di database yang sedang dikonfigurasi, kemudian membuat ulang tabel dan menjalankan seeder. Gunakan hanya pada lingkungan pengembangan atau database pengujian. Jangan jalankan pada database yang berisi data penting.

### 7. Siapkan penyimpanan file publik

Buat symbolic link agar gambar sampul yang disimpan pada Laravel Storage dapat diakses oleh aplikasi:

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

Buka **http://127.0.0.1:8000** di peramban. Untuk mode pengembangan dengan hot reload, jalankan `npm run dev` di terminal terpisah.

### Masalah umum

| Gejala | Solusi |
|---|---|
| `could not find driver` | Aktifkan ekstensi `pdo_mysql` pada konfigurasi PHP. |
| `Connection refused` | Pastikan MySQL berjalan dan konfigurasi koneksi pada `.env` sudah benar. |
| `Access denied for user` | Periksa username, password, host akun MySQL, dan hak akses database. |
| `Vite manifest not found` | Jalankan `npm install` dan `npm run build`. |
| Gambar sampul tidak tampil | Jalankan `php artisan storage:link`. |
| `419 Page Expired` | Pastikan `APP_KEY` sudah terisi, kemudian muat ulang halaman. |
| Database tidak ditemukan | Pastikan database `zurabooks` sudah dibuat sebelum menjalankan migrasi. |
| Seeder Admin gagal karena password kosong | Isi `ADMIN_PASSWORD` pada `.env` sebelum menjalankan `php artisan migrate --seed`. |

---

## RESTful API

ZuraBooks menyediakan RESTful API untuk mengakses dan mengelola data buku dalam format JSON.

| Method | Endpoint | Keterangan | Autentikasi |
|---|---|---|---|
| GET | `/api/books` | Menampilkan daftar buku | Publik |
| GET | `/api/books/{id}` | Menampilkan detail buku berdasarkan ID | Publik |
| POST | `/api/login` | Login Admin dan mendapatkan token | Publik |
| POST | `/api/logout` | Logout dan mencabut token yang digunakan | Bearer Token |
| POST | `/api/books` | Menambahkan buku | Bearer Token |
| PUT | `/api/books/{id}` | Memperbarui data buku | Bearer Token |
| PATCH | `/api/books/{id}` | Memperbarui sebagian data buku | Bearer Token |
| DELETE | `/api/books/{id}` | Menghapus buku | Bearer Token |

Endpoint `GET /api/books` mendukung:

- Pencarian berdasarkan judul atau nama penulis melalui parameter `search`.
- Filter kategori melalui parameter `category_id`.
- Pagination dengan maksimal 10 buku per halaman.

### Autentikasi API

Autentikasi API menggunakan Laravel Sanctum dengan Bearer Token.

1. Kirim `email` dan `password` Admin ke `POST /api/login` dengan format JSON.
2. Ambil nilai `access_token` dari respons login.
3. Sertakan token pada header `Authorization: Bearer <token>` ketika mengakses endpoint yang dilindungi.
4. Kirim permintaan ke `POST /api/logout` untuk mencabut token yang sedang digunakan.

Endpoint login dibatasi maksimal **5 permintaan per menit**.

Contoh header untuk endpoint yang memerlukan autentikasi:

```http
Accept: application/json
Authorization: Bearer <token>
```

### Akun Admin Awal

Akun Admin dibuat oleh `AdminSeeder` ketika menjalankan `php artisan migrate --seed`.

| Pengaturan | Nilai |
|---|---|
| Email default | `admin@gmail.com` |
| Password | Ditentukan melalui `ADMIN_PASSWORD` pada file `.env` |

Email Admin dapat diubah melalui `ADMIN_EMAIL`. Password wajib diisi melalui `ADMIN_PASSWORD` sebelum menjalankan seeder. Password disimpan menggunakan mekanisme hashing Laravel.

---

## Pengujian

Jalankan pengujian aplikasi menggunakan PHPUnit:

```bash
php artisan test
```

Pengujian API juga dapat dilakukan menggunakan Postman atau `curl`. Sertakan header `Accept: application/json` agar respons kesalahan dikembalikan dalam format JSON.

## Keamanan

- Halaman administrasi dilindungi menggunakan autentikasi Laravel.
- Password pengguna disimpan menggunakan mekanisme hashing Laravel.
- Endpoint perubahan data buku dan logout API dilindungi middleware `auth:sanctum`.
- Token API dapat dicabut melalui endpoint logout.
- Endpoint login API memiliki pembatasan percobaan menggunakan middleware `throttle`.
- Kredensial database dan konfigurasi sensitif disimpan dalam file `.env`.
- File `.env` tidak boleh diunggah ke repositori publik; gunakan `.env.example` sebagai template konfigurasi.

## Pengembang

**Maulana Praza Karyuda**

GitHub: [@Prazaa](https://github.com/Prazaa)

Repository: [Prazaa/ZuraBooks](https://github.com/Prazaa/ZuraBooks)