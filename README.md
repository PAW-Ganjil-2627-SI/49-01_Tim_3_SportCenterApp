# Sport Center

Aplikasi Laravel untuk mengelola lapangan, alat olahraga, pelatih, pelanggan, dan pemesanan.

## Fitur

- Login administrator
- CRUD lapangan dan upload gambar
- CRUD alat olahraga
- CRUD pelatih dan status lisensi
- CRUD pelanggan dan status keanggotaan
- CRUD serta status pemesanan
- Perhitungan biaya lapangan, pelatih, dan alat
- Filter pencarian dan paginasi
- Tampilan terang dan gelap
- Penyimpanan gambar melalui Laravel Storage

## Persiapan

1. Pastikan Laragon, MySQL, PHP 8.3, Composer, dan Node.js aktif.
2. Buat database MySQL:

```sql
CREATE DATABASE db_sport_center;
```

3. Jalankan perintah berikut:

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

## Akun Seeder

- Email: `admin@sportcenter.test`
- Password: `password`

Akun dapat diubah melalui  `SEED_ADMIN_*` di file `.env`.

## Pengujian

```bash
php artisan test
npm run build
vendor/bin/pint --dirty --format agent
``` 
