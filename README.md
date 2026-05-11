# PiketWay

Sistem manajemen piket dan absensi berbasis web yang dibangun dengan Laravel. Aplikasi ini memudahkan pengelolaan jadwal piket, pencatatan absensi siswa, dan pelaporan aktivitas.

## Fitur Utama

- **Manajemen Siswa**: Kelola data siswa dengan mudah
- **Jadwal Piket**: Buat dan kelola jadwal piket siswa
- **Sistem Absensi**: Pencatatan absensi siswa real-time
- **Laporan Aktivitas**: Buat dan kelola laporan kegiatan
- **Dashboard**: Visualisasi data dan statistik
- **User Authentication**: Sistem autentikasi pengguna yang aman

## Teknologi

- **Backend**: Laravel Framework
- **Frontend**: Blade Template + Vite
- **Database**: MySQL/PostgreSQL
- **Testing**: PHPUnit

## Requirements

- PHP 8.1 atau lebih tinggi
- Composer
- Node.js & NPM
- MySQL 5.7 atau lebih tinggi

## Instalasi

1. Clone repository ini:
```bash
git clone https://github.com/alditfq/PiketWay.git
cd PiketWay
```

2. Install dependencies PHP:
```bash
composer install
```

3. Install dependencies Node.js:
```bash
npm install
```

4. Buat file `.env` dari template:
```bash
cp .env.example .env
```

5. Generate application key:
```bash
php artisan key:generate
```

6. Configure database di file `.env`

7. Jalankan migrations:
```bash
php artisan migrate
```

8. Jalankan seeders (opsional):
```bash
php artisan db:seed
```

9. Build frontend assets:
```bash
npm run build
```

## Menjalankan Aplikasi

### Development Server
```bash
php artisan serve
```

### Development Frontend (Watch)
```bash
npm run dev
```

## Struktur Project

```
piketway/
├── app/
│   ├── Http/Controllers/     # Controllers
│   ├── Models/               # Eloquent Models
│   ├── Helpers/              # Helper functions
│   └── Providers/            # Service Providers
├── database/
│   ├── migrations/           # Database Migrations
│   ├── seeders/              # Database Seeders
│   └── factories/            # Model Factories
├── resources/
│   ├── css/                  # CSS files
│   ├── js/                   # JavaScript files
│   └── views/                # Blade Templates
├── routes/
│   ├── web.php               # Web routes
│   └── console.php           # Console routes
├── storage/                  # File storage
├── tests/                    # Unit & Feature tests
└── config/                   # Configuration files
```

## Models

### User
User dalam sistem yang dapat berupa admin, guru, atau siswa.

### Siswa
Data siswa yang terdaftar dalam sistem.

### Jadwal
Jadwal piket siswa yang telah dibuat.

### Absensi
Pencatatan kehadiran siswa berdasarkan jadwal.

### Laporan
Laporan aktivitas dan kegiatan piket.

## Testing

Jalankan unit tests:
```bash
php artisan test
```

## Kontribusi

Kontribusi sangat diterima! Silahkan buat pull request untuk perbaikan atau fitur baru.

## Lisensi

Proyek ini dilisensikan di bawah [MIT License](LICENSE).

## Kontak

Untuk pertanyaan atau saran, silahkan hubungi melalui GitHub atau email.
