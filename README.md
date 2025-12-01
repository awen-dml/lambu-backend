# Lambu Backend

Lambu Backend adalah aplikasi backend berbasis Laravel yang menyediakan API dan panel admin untuk mengelola listings dan transaksi. Aplikasi ini menggunakan Filament sebagai admin panel untuk kemudahan pengelolaan data.

## Fitur Utama

- **Manajemen Listings**: CRUD operations untuk listings (kemungkinan properti atau item rental).
- **Manajemen Transaksi**: Pengelolaan transaksi terkait listings.
- **Panel Admin Filament**: Interface admin yang user-friendly untuk mengelola data.
- **API Endpoints**: RESTful API untuk integrasi dengan frontend atau aplikasi lain.
- **Autentikasi**: Sistem login, registrasi, dan verifikasi email.
- **Dashboard Widgets**: Chart transaksi bulanan, overview statistik, dan daftar transaksi menunggu.

## Teknologi yang Digunakan

- **Laravel**: Framework PHP untuk backend.
- **Filament**: Admin panel builder untuk Laravel.
- **MySQL/PostgreSQL**: Database (sesuai konfigurasi).
- **Composer**: Dependency management.
- **PHPUnit**: Testing framework.

## Instalasi

1. **Clone Repository**:
   ```bash
   git clone <repository-url>
   cd lambu-backend
   ```

2. **Install Dependencies**:
   ```bash
   composer install
   ```

3. **Konfigurasi Environment**:
   - Salin file `.env.example` ke `.env`:
     ```bash
     cp .env.example .env
     ```
   - Edit `.env` untuk mengatur database, mail, dll.

4. **Generate Application Key**:
   ```bash
   php artisan key:generate
   ```

5. **Jalankan Migrations**:
   ```bash
   php artisan migrate
   ```

6. **Seed Database (opsional)**:
   ```bash
   php artisan db:seed
   ```

## Menjalankan Aplikasi

1. **Start Server**:
   ```bash
   php artisan serve
   ```
   Aplikasi akan berjalan di `http://localhost:8000`.

2. **Akses Panel Admin**:
   - Kunjungi `/admin` untuk panel Filament.
   - Login dengan akun admin yang telah dibuat.

## API Endpoints

### Listings
- `GET /api/listings` - Mendapatkan semua listings
- `POST /api/listings` - Membuat listing baru
- `GET /api/listings/{id}` - Mendapatkan detail listing
- `PUT /api/listings/{id}` - Update listing
- `DELETE /api/listings/{id}` - Hapus listing

### Transaksi
- `GET /api/transactions` - Mendapatkan semua transaksi
- `POST /api/transactions` - Membuat transaksi baru
- `GET /api/transactions/{id}` - Mendapatkan detail transaksi
- `PUT /api/transactions/{id}` - Update transaksi
- `DELETE /api/transactions/{id}` - Hapus transaksi

### Autentikasi
- `POST /api/register` - Registrasi user baru
- `POST /api/login` - Login
- `POST /api/logout` - Logout
- `POST /api/forgot-password` - Reset password

## Testing

Jalankan test dengan PHPUnit:
```bash
php artisan test
```

Atau gunakan Pest jika dikonfigurasi:
```bash
./vendor/bin/pest
```

## Struktur Proyek

- `app/Models/` - Model Eloquent (User, Listing, Transaction)
- `app/Http/Controllers/` - Controllers untuk API dan web
- `app/Filament/Resources/` - Resource Filament untuk admin panel
- `database/migrations/` - Database migrations
- `routes/` - Route definitions (api.php, web.php)
- `tests/` - Unit dan feature tests

## Kontribusi

1. Fork repository
2. Buat branch fitur baru (`git checkout -b feature/nama-fitur`)
3. Commit perubahan (`git commit -am 'Tambah fitur baru'`)
4. Push ke branch (`git push origin feature/nama-fitur`)
5. Buat Pull Request

## Lisensi

Proyek ini menggunakan lisensi MIT.
