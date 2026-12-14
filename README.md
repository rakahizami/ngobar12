# Ngobar

Aplikasi Laravel 12 untuk pengelolaan data rayon dan rombongan belajar.

## Persyaratan

- PHP 8.2 atau lebih baru
- Composer
- Node.js dan npm

## Menjalankan aplikasi

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm install
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000/login` untuk masuk. Akun belum dibuat otomatis. Buat akun pertama melalui Tinker:

```bash
php artisan tinker
```

```php
\App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => \Illuminate\Support\Facades\Hash::make('ganti-dengan-kata-sandi-kuat'),
]);
```

## Struktur data

- `tb_rayon`: `id`, `rayon`, `ps`, `no_ps`, `jumlah_murid_rayon`
- `tb_rombel`: `id`, `rombel`, `jumlah_murid_rombel`

Setelah masuk, gunakan menu **Rayon** dan **Rombel** untuk melihat, menambah, mengubah, dan menghapus data. Model Eloquent yang tersedia: `App\Models\Rayon` dan `App\Models\Rombel`.

Jalankan pengujian dengan `php artisan test`.
