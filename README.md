# Template Toko Arieno - Pengelolaan Produk

Aplikasi CRUD produk menggunakan Laravel 12, Blade, MySQL, dan Bootstrap 5.

## Membuat Proyek Laravel Baru

Pastikan PHP dan Composer sudah terpasang. Untuk membuat proyek Laravel baru, jalankan perintah berikut di terminal:

```bash
composer create-project laravel/laravel nama-aplikasi
cd nama-aplikasi
```

Perintah tersebut akan membuat folder `nama-aplikasi` berisi proyek Laravel baru. Jika ingin menggunakan versi Laravel tertentu, tambahkan versinya, misalnya `composer create-project laravel/laravel:^12.0 nama-aplikasi`.

## Menjalankan Proyek Laravel Baru

Dari dalam folder proyek, siapkan file konfigurasi dan application key:

```bash
cp .env.example .env
composer install
php artisan key:generate
```

Di Windows PowerShell, gunakan `Copy-Item .env.example .env` sebagai pengganti perintah `cp`.

Atur koneksi database di file `.env` sesuai konfigurasi lokal. Contoh untuk MySQL:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=
```

Pastikan database tersebut sudah dibuat, lalu jalankan migrasi dan server pengembangan:

```bash
php artisan migrate
php artisan serve
```

Buka alamat yang ditampilkan Artisan, biasanya `http://127.0.0.1:8000`.

## Menjalankan Template Ini

Salin/clone template ini, lalu buka terminal di folder proyek. Buat file environment dan pasang dependensi:

```powershell
Copy-Item .env.example .env
composer install
```

Atur koneksi MySQL di `.env` seperti contoh di atas dan pastikan databasenya sudah dibuat. Kemudian jalankan perintah Artisan:

```bash
php artisan key:generate
php artisan migrate
php artisan serve --host=127.0.0.1 --port=8000
```

Jika PHP belum ditambahkan ke `PATH` (contohnya pada instalasi Laragon), ganti `php` dengan path menuju `php.exe` milik Laragon pada setiap perintah Artisan. Buka `http://127.0.0.1:8000/products` untuk halaman produk.

## Struktur Fitur

- `app/Models/Product.php`
- `app/Http/Controllers/ProductController.php`
- `database/migrations/2026_12_02_000000_create_products_table.php`
- `resources/views/products/`
- `resources/views/layouts/app.blade.php`
- `routes/web.php`
