# Sistem Informasi Museum

Aplikasi manajemen museum berbasis web yang dibangun dengan Laravel 11 untuk mengelola data pengunjung dan peminjaman ruang dengan sistem yang bersih dan efisien.

## 🎯 Fitur Utama

### 1. Dashboard

- 📊 Grafik kunjungan interaktif (total dan per kategori)
- 📈 Statistik pengunjung real-time
- 📅 Auto-periode bulan berjalan

### 2. Manajemen Pengunjung

- **Pengunjung Hari Ini**: Quick add/subtract dengan detail institusi
- **Riwayat Pengunjung**: Histori lengkap dengan filter tanggal
- **Statistik Institusi**: Analisa kunjungan per institusi dan kategori
- **Import/Export**: Excel untuk bulk data entry

### 3. Peminjaman Ruang

- 📝 Pengajuan dan tracking peminjaman
- 📤 Export laporan ke Excel
- ✅ Sistem approval sederhana

### 4. Role-Based Access Control

- **Guest**: View-only semua halaman (public dashboard)
- **Admin**: Full access untuk kelola data

## 🛠 Tech Stack

- **Framework**: Laravel 11
- **Frontend**: Bootstrap 5, Chart.js 4.4.1, Font Awesome 6
- **Database**: MySQL
- **Export**: Maatwebsite Excel 3.1
- **PHP**: 8.2+

## 📁 Struktur Proyek

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── PeminjamanRuangController.php
│   │   └── PengunjungController.php
│   ├── Middleware/
│   │   └── AdminMiddleware.php
│   └── Requests/
│       ├── BasePeminjamanRuangRequest.php (Base class)
│       ├── StorePeminjamanRuangRequest.php
│       └── UpdatePeminjamanRuangRequest.php
├── Models/
│   ├── PeminjamanRuang.php
│   ├── Pengunjung.php
│   ├── PengunjungDetail.php
│   ├── PengunjungGratis.php
│   └── User.php
├── Observers/
│   ├── PengunjungDetailObserver.php
│   └── PengunjungGratisObserver.php
├── Services/
│   └── PengunjungService.php (Centralized logic)
└── Exports/
    └── PeminjamanRuangExport.php

resources/views/
├── layouts/
│   └── app.blade.php
├── auth/
│   └── login.blade.php
├── components/
│   ├── detail-category-modal.blade.php
│   ├── pengunjung-modal.blade.php
│   ├── pengunjung-table-cell.blade.php (Reusable)
│   ├── quick-add-categories.blade.php
│   └── stat-card.blade.php
└── dashboard/
    ├── index.blade.php
    ├── pengunjung-hari-ini.blade.php
    ├── riwayat-pengunjung.blade.php
    ├── statistik-institusi.blade.php
    └── peminjaman-ruang/
        ├── index.blade.php
        ├── create.blade.php
        └── edit.blade.php
```

## 🚀 Instalasi

### Requirement

- PHP >= 8.2
- Composer
- MySQL/MariaDB
- Node.js & NPM

### Langkah Instalasi

1. Clone repository

```bash
git clone <repository-url>
cd Museum
```

2. Install dependencies

```bash
composer install
npm install
```

3. Setup environment

```bash
cp .env.example .env
php artisan key:generate
```

4. Konfigurasi database di `.env`

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=museum
DB_USERNAME=root
DB_PASSWORD=
```

5. Jalankan migrasi dan seeder

```bash
php artisan migrate --seed
```

Default credentials:

- Email: `admin@museum.com`
- Password: `admin123`

6. Build assets

```bash
npm run build
```

8. Jalankan aplikasi

```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## 🗄️ Database Schema

### Tabel Utama

**users**

- id, name, email, password, role (admin), timestamps

**pengunjung**

- id, tanggal (unique), paud, sd, smp, sma, wna, umum, penelitian, gratis, keterangan, timestamps

**pengunjung_detail**

- id, pengunjung_id (FK), kategori (enum), institusi, jumlah, timestamps

**pengunjung_gratis_detail**

- id, pengunjung_id (FK), institusi, jumlah, timestamps

**peminjaman_ruang**

- id, nama_peminjam, tanggal_pinjam, dasar_peminjaman, keterangan, timestamps

### Relasi

- `pengunjung` has many `pengunjung_detail` (cascade delete)
- `pengunjung` has many `pengunjung_gratis_detail` (cascade delete)

### Migrations

File migration yang bersih dan semantic:

1. `0001_01_01_000000_create_users_and_sessions_tables.php`
2. `0001_01_01_000001_create_cache_tables.php`
3. `0001_01_01_000002_create_jobs_tables.php`
4. `2026_01_01_000001_create_pengunjung_table.php`
5. `2026_01_01_000002_create_pengunjung_detail_table.php`
6. `2026_01_01_000003_create_pengunjung_gratis_detail_table.php`
7. `2026_01_01_000004_create_peminjaman_ruang_table.php`

## 👤 Default Credentials

- **Email**: admin@museum.com
- **Password**: admin123
- **Role**: Admin (full access)

## Deployment ke Production

### Checklist Sebelum Deploy:

1. **Environment**

```bash
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
```

2. **Optimize**

```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
```

3. **Permission** (Linux/Unix)

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

4. **Database**

- Backup database secara rutin
- Pastikan migration sudah jalan: `php artisan migrate --force`

5. **Security**

- Pastikan `.env` tidak ter-commit
- Generate APP_KEY baru untuk production
- Set session secure: `SESSION_SECURE_COOKIE=true`
- Set HTTPS: `SESSION_SAME_SITE=strict`

### Web Server Configuration

#### Apache (.htaccess sudah ada di public)

Document root: `/path/to/Museum/public`

#### Nginx

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /path/to/Museum/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

## Maintenance

### Backup Database

```bash
php artisan db:backup
```

### Clear Cache

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Update Dependencies

```bash
composer update
npm update
npm run build
```

## 📚 Dokumentasi

File dokumentasi yang tersedia:

- `00_BACA_INI_DULU.md`: Ringkasan lengkap sistem & verifikasi
- `VERIFIKASI_SEMUA_FITUR.md`: Hasil verifikasi lengkap semua fitur
- `PANDUAN_TESTING_STEP_BY_STEP.md`: Panduan testing step-by-step
- `PANDUAN_IMPORT_EXCEL.md`: Panduan import data dari Excel
- `PROJECT_SUMMARY.md`: Summary lengkap project & timeline
- `FITUR_VERIFICATION_CHECKLIST.md`: Checklist 100+ features
- `FITUR_TEST_LENGKAP.md`: Testing guide dengan scenario lengkap

## 🤝 Support

Untuk bug report atau feature request, silakan buat issue di repository.

## License

Aplikasi ini adalah proprietary software untuk Museum.
