# FinTrack — Manajemen Keuangan
Aplikasi manajemen keuangan fullstack Laravel + JWT Auth

## Stack
- **Backend**: Laravel 10 + REST API
- **Auth**: JWT (tymon/jwt-auth)
- **Frontend**: Blade SPA (Vanilla JS, Gradient Aesthetic)
- **Database**: MySQL

## Setup di Laragon

### 1. Buat project Laravel baru
```bash
composer create-project laravel/laravel fintrack-app
cd fintrack-app
```

### 2. Install JWT package
```bash
composer require tymon/jwt-auth
php artisan vendor:publish --provider="Tymon\JWTAuth\Providers\LaravelServiceProvider"
php artisan jwt:secret
```

### 3. Copy file dari ZIP ini ke project
Salin semua file dari ZIP ke dalam folder fintrack-app (timpa yang ada)

### 4. Konfigurasi .env
```
DB_DATABASE=fintrack
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Update config/auth.php
Ubah bagian guards:
```php
'guards' => [
    'web' => [
        'driver' => 'session',
        'provider' => 'users',
    ],
    'api' => [
        'driver' => 'jwt',
        'provider' => 'users',
    ],
],
```

### 6. Update app/Models/User.php
Tambahkan implements JWTSubject dan 2 method:
```php
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    // ...existing code...

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
}
```

### 7. Buat database & migrate
```bash
# Buat database 'fintrack' di HeidiSQL
php artisan migrate
```

### 8. Jalankan
```bash
php artisan serve
```
Buka http://localhost:8000

## API Endpoints
| Method | Endpoint | Auth | Keterangan |
|--------|----------|------|------------|
| POST | /api/register | - | Registrasi |
| POST | /api/login | - | Login |
| POST | /api/logout | JWT | Logout |
| GET | /api/me | JWT | Info user |
| GET | /api/transaksi | JWT | List + ringkasan |
| POST | /api/transaksi | JWT | Tambah transaksi |
| PUT | /api/transaksi/{id} | JWT | Edit transaksi |
| DELETE | /api/transaksi/{id} | JWT | Hapus transaksi |
