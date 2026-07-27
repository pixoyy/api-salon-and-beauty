# API Salon and Beauty

Laravel API untuk aplikasi salon dan beauty.

## Prasyarat

- PHP 8.3+
- Composer 2.x
- MySQL 8+
- Node.js 18+ jika ingin menjalankan Vite / asset build

## Setup Pertama Kali

Ikuti langkah berikut dari folder project ini:

1. Install dependency PHP.

```bash
composer install
```

2. Copy file environment.

```bash
copy .env.example .env
```

3. Generate application key.

```bash
php artisan key:generate
```

4. Sesuaikan koneksi database di file `.env`.

Contoh:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=salon_and_beauty
DB_USERNAME=root
DB_PASSWORD=
```

5. Jalankan migration dan data awal.

```bash
php artisan migrate --seed
```

6. Buat symbolic link storage jika API memakai file upload.

```bash
php artisan storage:link
```

7. Jalankan server API.

```bash
php artisan serve
```

API akan tersedia di:

```bash
http://127.0.0.1:8000
```

## Jalankan Semua Service Sekaligus

Jika ingin menjalankan server, queue, log viewer, dan Vite secara bersamaan:

```bash
composer run dev
```

## Command Tambahan

- Generate dokumentasi API:

```bash
php artisan scribe:generate
```

