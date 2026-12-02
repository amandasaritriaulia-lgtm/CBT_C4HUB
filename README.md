# C4 Hub

Portal informasi dan kegiatan Rayon Cibedug 4, SMK Wikrama Bogor. Aplikasi dibuat dengan Laravel, Blade, dan Eloquent ORM.

## Menjalankan aplikasi

1. Pasang dependensi PHP dan JavaScript:

   ```sh
   composer install
   npm install
   ```

2. Salin `.env.example` menjadi `.env`, atur koneksi database, lalu buat application key:

   ```sh
   php artisan key:generate
   ```

3. Jalankan migrasi serta data contoh:

   ```sh
   php artisan migrate --seed
   ```

4. Jalankan aplikasi:

   ```sh
   php artisan serve
   ```

Untuk login admin lokal setelah seeding, gunakan akun demo yang didefinisikan di `database/seeders/DatabaseSeeder.php`. Ganti kredensial demo sebelum aplikasi dipublikasikan.

## Fitur

- Informasi dan pengumuman rayon.
- Jadwal kegiatan yang dikelola administrator.
- Autentikasi siswa dan administrator.

## Pengujian

```sh
php artisan test
```

