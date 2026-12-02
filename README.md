# Template Toko Arieno - Pengelolaan Produk

Aplikasi CRUD produk menggunakan Laravel 12, Blade, MySQL, dan Bootstrap 5.

## Menjalankan Proyek

Salin folder template ini ke folder baru, buat file environment, lalu siapkan database.

```powershell
Copy-Item .env.example .env
composer install
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe artisan key:generate
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe artisan migrate
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe artisan serve --host=127.0.0.1 --port=8000
```

Buka `http://127.0.0.1:8000/products`.

## Struktur Fitur

- `app/Models/Product.php`
- `app/Http/Controllers/ProductController.php`
- `database/migrations/2026_12_02_000000_create_products_table.php`
- `resources/views/products/`
- `resources/views/layouts/app.blade.php`
- `routes/web.php`
