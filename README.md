# Sport Center

Aplikasi Laravel untuk mengelola lapangan, alat olahraga, pelatih, pelanggan, dan pemesanan.

## Role

- **Admin:** CRUD semua modul dan mengubah status pemesanan.
- **User:** melihat dashboard dan data tanpa akses tambah, edit, atau hapus.

## Persiapan

```bash
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
npm run build
php artisan serve
```

Pastikan MySQL telah aktif dan database `db_sport_center` tersedia.

## Akun Seeder Lokal

- Admin: `admin@sportcenter.test` / `password`
- User: `user@sportcenter.test` / `password`

Akun dapat diubah melalui variabel `SEED_ADMIN_*` dan `SEED_USER_*` di `.env`.

## Pengujian

```bash
php artisan test
npm run build
vendor/bin/pint --dirty --format agent
```
