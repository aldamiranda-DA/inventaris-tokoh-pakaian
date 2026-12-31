# Sistem Informasi Inventaris Toko Pakaian

Aplikasi Laravel untuk mencatat barang, kategori, lokasi, serta barang masuk dan keluar.

## Kebutuhan
PHP 8.4.1 atau lebih baru, Composer, MySQL.

## Instalasi
```bash
composer install
cp .env.example .env
php artisan key:generate
# atur DB_CONNECTION=mysql dan DB_* di .env
php artisan migrate --seed
php artisan serve
```

## Uji
```bash
php artisan test
```

## Akun uji
`admin@inventaris.test` dan `petugas@inventaris.test`. Kata sandi dibagikan secara privat.

## Dokumentasi
- [ERD](ERD.md)
- [Daftar endpoint API](Dokumentasi_Postman/Daftar_URL_API_Postman.md)

## Deployment
Isi `.env` server dengan `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, dan `SANCTUM_STATEFUL_DOMAINS` (domain aplikasi). Arahkan web server ke folder `public`.

## Berkas UAS
- [Laporan](docs/Laporan_Kelompok_4.pdf)
- [Screenshot](docs/screenshot)
- [Daftar yang belum selesai](docs/BELUM_SELESAI.md)
