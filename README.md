# Sistem Inventori Barang

Aplikasi manajemen inventori barang berbasis Laravel dengan AdminLTE dan SweetAlert.

## Persyaratan Sistem

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL/MariaDB atau database lain yang didukung Laravel

## Instalasi

### 1. Clone Repository

```bash
git clone <repository-url>
cd inventori-barang
```

### 2. Install Dependencies PHP

```bash
composer install
```

### 3. Install Dependencies JavaScript

```bash
npm install
```

### 4. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

### 5. Konfigurasi Database

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventori_barang
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Migrasi Database

Jalankan migrasi untuk membuat tabel-tabel database:

```bash
php artisan migrate
```

Jika ingin menjalankan seeder (opsional):

```bash
php artisan db:seed
```

### 7. Build Assets

Compile assets frontend:

```bash
npm run build
```

Atau untuk development dengan hot reload:

```bash
npm run dev
```

### 8. Jalankan Aplikasi

```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## Package yang Digunakan

### AdminLTE (jeroennoten/laravel-adminlte)

AdminLTE adalah template admin dashboard yang sudah terintegrasi dengan Laravel.

**Versi:** ^3.15

**Instalasi:**

```bash
composer require jeroennoten/laravel-adminlte
```

**Publish assets dan konfigurasi:**

```bash
php artisan adminlte:install
```

**Publish file konfigurasi:**

```bash
php artisan vendor:publish --provider="JeroenNoten\LaravelAdminLte\AdminLteServiceProvider" --tag=config
```

**Publish views (opsional):**

```bash
php artisan vendor:publish --provider="JeroenNoten\LaravelAdminLte\AdminLteServiceProvider" --tag=views
```

**Dokumentasi:** https://github.com/jeroennoten/Laravel-AdminLTE

### SweetAlert (realrashid/sweet-alert)

SweetAlert adalah library untuk membuat alert/notifikasi yang cantik dan interaktif.

**Versi:** ^7.3

**Instalasi:**

```bash
composer require realrashid/sweet-alert
```

**Publish konfigurasi:**

```bash
php artisan vendor:publish --provider="RealRashid\SweetAlert\SweetAlertServiceProvider"
```

**Penggunaan di Controller:**

```php
use RealRashid\SweetAlert\Facades\Alert;

// Success alert
Alert::success('Berhasil', 'Data berhasil disimpan');

// Error alert
Alert::error('Gagal', 'Terjadi kesalahan');

// Warning alert
Alert::warning('Peringatan', 'Perhatian!');

// Info alert
Alert::info('Informasi', 'Data telah diperbarui');

// Konfirmasi sebelum hapus
Alert::question('Hapus Data?', 'Data akan dihapus permanen');
```

**Penggunaan di Blade:**

```blade
@include('sweetalert::alert')
```

Atau menggunakan helper:

```blade
{!! sweetalert() !!}
```

**Dokumentasi:** https://github.com/realrashid/sweet-alert

## Instalasi Cepat (One Command)

Jika sudah setup composer.json dengan script, jalankan:

```bash
composer setup
```

Script ini akan otomatis menjalankan:
- `composer install`
- Copy `.env.example` ke `.env`
- `php artisan key:generate`
- `php artisan migrate`
- `npm install`
- `npm run build`

## Development

Untuk menjalankan development server dengan hot reload:

```bash
composer dev
```

Atau manual:

```bash
# Terminal 1 - Laravel Server
php artisan serve

# Terminal 2 - Vite Dev Server
npm run dev

# Terminal 3 - Queue Worker (jika menggunakan queue)
php artisan queue:listen
```

## Testing

Jalankan test:

```bash
composer test
```

Atau:

```bash
php artisan test
```

## Struktur Project

```
inventori-barang/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
├── config/
│   └── adminlte.php          # Konfigurasi AdminLTE
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── views/
│   │   ├── layouts/          # Layout AdminLTE
│   │   └── ...
│   └── js/
├── routes/
│   └── web.php
└── public/
```

## Troubleshooting

### Error: Class not found

```bash
composer dump-autoload
```

### Assets tidak muncul

```bash
php artisan adminlte:install --force
npm run build
```

### Permission denied

```bash
chmod -R 775 storage bootstrap/cache
```

### Clear cache

```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

## Lisensi

MIT License
