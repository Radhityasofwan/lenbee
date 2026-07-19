# 🚀 SETUP LOCAL - Lenbee LMS

Panduan lengkap instalasi dan konfigurasi Lenbee LMS di lingkungan lokal (development).

---

## 📋 PREREQUISITES

### Software Wajib
| Software | Version Minimum | Keterangan |
|-----------|-----------------|------------|
| **PHP** | 8.1+ | Extension: `mbstring`, `xml`, `curl`, `zip`, `mysql`, `gd` |
| **MySQL** | 8.0+ | Atau MariaDB 10.3+ |
| **Composer** | 2.x | Dependency manager PHP |
| **Node.js** | 18.x | Runtime JavaScript |
| **npm** | 9.x | Package manager Node.js |

### Cek Version
```bash
php -v          # harus 8.1+
mysql -V        # harus 8.0+
composer -V     # harus 2.x
node -v         # harus 18.x
npm -v          # harus 9.x
```

### Extension PHP yang Dibutuhkan
```bash
php -m | grep -E "mbstring|xml|curl|zip|mysql|gd"
```

Jika ada extension yang missing, install melalui Homebrew:
```bash
brew install php
brew install mysql
```

---

## 🔧 STEP-BY-STEP INSTALLATION

### STEP 1: Clone Repository (Jika belum)
```bash
cd /Applications/XAMPP/xamppfiles/htdocs
# Jika sudah clone, skip ke step 2
```

### STEP 2: Install PHP Dependencies
```bash
cd /Applications/XAMPP/xamppfiles/htdocs/lenbee
composer install
```

**Output yang diharapkan:**
```
Generating autoload files
Package manifest generated successfully.
```

**Troubleshooting:**
```bash
# Jika error permission
chmod +x artisan

# Jika error memory limit
COMPOSER_MEMORY_LIMIT=-1 composer install
```

### STEP 3: Install JavaScript Dependencies
```bash
npm install
```

**Output yang diharapkan:**
```
added 256 packages in 15s
```

**Troubleshooting:**
```bash
# Clear cache jika ada konflik
rm -rf node_modules package-lock.json
npm install
```

### STEP 4: Setup Environment File
```bash
# Copy file environment
cp .env.example .env

# Jika .env.example tidak ada, buat manual
nano .env
```

**Isi `.env` dengan konfigurasi berikut:**
```env
APP_NAME="LMS Lenbee"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lenbee_local
DB_USERNAME=root
DB_PASSWORD=

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### STEP 5: Generate Application Key
```bash
php artisan key:generate
```

**Output yang diharapkan:**
```
Application key set successfully.
```

### STEP 6: Create Database
```bash
# Masuk ke MySQL
mysql -u root -p

# Di MySQL prompt, jalankan:
CREATE DATABASE lenbee_local CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

**Atau via one-liner:**
```bash
mysql -u root -e "CREATE DATABASE lenbee_local CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### STEP 7: Run Database Migrations
```bash
php artisan migrate
```

**Output yang diharapkan:**
```
Migration table created successfully.
Migrating: 2025_08_04_191321_create_tenants_table
Migrating: 2025_08_04_191333_modify_users_table_add_tenant_and_role
... (total 25 migrations)
```

**Struktur Database yang Dibuat:**
- `users` - User authentication & roles
- `tenants` - Multi-tenant lembaga
- `programs` - Program pembelajaran
- `classrooms` - Kelas/kelompok belajar
- `materials` - Materi pembelajaran
- `assignments` - Tugas & ujian
- `assignment_submissions` - Jawaban tugas
- `schedules` - Jadwal kelas
- `invoices` - Tagihan & pembayaran
- `certificates` - Sertifikat kelulusan
- `activity_logs` - Audit log aktivitas
- `scores` - Nilai & progress
- `attendances` - Kehadiran siswa
- `comments` - Komentar & diskusi

### STEP 8: Seed Database (Optional - Recommended)
```bash
php artisan db:seed
```

**Data yang di-seed:**
- 1 Tenant default (lenbee)
- 5 User test (Admin, Owner, Teacher, Student, Parent)
- Sample data untuk testing

### STEP 9: Build Frontend Assets
```bash
npm run build
```

**Output yang diharapkan:**
```
> build
> vite build

vite v5.0.0 building for production...
✓ 256 modules transformed.
public/build/assets/app-xyz.css   23.45 kB
public/build/assets/app-abc.js    4.12 kB
```

### STEP 10: Start Development Server
```bash
# Opsi 1: Artisan Serve (Recommended untuk development)
php artisan serve --host=127.0.0.1 --port=8000

# Opsi 2: XAMPP Apache (Jika pakai XAMPP)
# Langsung akses via browser:
# http://localhost/lenbee/public
```

**Output yang diharapkan:**
```
INFO  Server running on [http://127.0.0.1:8000].
Press Ctrl+C to stop the server.
```

### STEP 11: Akses Aplikasi
Buka browser dan akses:
- **URL:** `http://127.0.0.1:8000`
- **Login:** Gunakan akun test di bawah

---

## 🔑 AKUN TEST

Semua password: **`password`**

| Role | Email | Tenant | Deskripsi |
|------|-------|--------|-----------|
| **System Admin** | `admin@example.com` | - | Akses seluruh sistem, manajemen tenant |
| **Owner** | `owner@example.com` | lenbee | Pemilik lembaga, kelola operasional |
| **Teacher** | `teacher@example.com` | lenbee | Pengajar, upload materi & nilai |
| **Student** | `student@example.com` | lenbee | Siswa, akses materi & kerjakan tugas |
| **Parent** | `orangtua@lenbee.com` | lenbee | Orang tua, pantau perkembangan anak |

---

## 🛠️ DEVELOPMENT WORKFLOW

### Watch Mode (Auto-reload pada perubahan)
```bash
# Terminal 1: Watch frontend assets
npm run dev

# Terminal 2: Development server
php artisan serve
```

### Clear Cache (Saat ada perubahan konfigurasi)
```bash
php artisan optimize:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Fresh Start (Reset database)
```bash
php artisan migrate:fresh --seed
```

### Run Tests
```bash
# Run semua tests
./vendor/bin/phpunit

# Run specific test
./vendor/bin/phpunit tests/Feature/AuthTest.php

# Run dengan coverage
XDEBUG_MODE=coverage ./vendor/bin/phpunit --coverage-html coverage
```

---

## 📁 STRUCTURE OVERVIEW

```
lenbee/
├── app/
│   ├── Actions/Fortify/          # Authentication logic
│   ├── Enums/
│   │   └── Role.php              # Role: ADMIN, OWNER, TEACHER, STUDENT, PARENT
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/            # System Admin controllers
│   │   │   ├── Auth/             # Login/Register/Password
│   │   │   ├── Teacher/          # Teacher controllers
│   │   │   ├── Student/          # Student controllers
│   │   │   └── Parent/           # Parent controllers
│   │   └── Middleware/
│   │       ├── CheckTenant.php   # Multi-tenant scope check
│   │       └── RoleMiddleware.php # Role-based access
│   └── Models/                   # Eloquent models
├── database/
│   ├── migrations/               # Database schema
│   └── seeders/                  # Sample data
├── resources/
│   ├── views/
│   │   ├── admin/                # Admin dashboard views
│   │   ├── teacher/              # Teacher dashboard views
│   │   ├── student/              # Student dashboard views
│   │   ├── parent/               # Parent dashboard views
│   │   ├── layouts/              # Layout templates
│   │   └── components/           # Blade components
│   └── js/                       # Vanilla JavaScript
├── routes/
│   ├── web.php                   # Web routes
│   └── fortify.php               # Fortify authentication routes
└── public/
    ├── build/                    # Compiled assets (Vite)
    └── index.php                 # Entry point
```

---

## ⚡ TEACH STACK (Untuk Context)

| Layer | Teknologi | Versi |
|-------|-----------|-------|
| **Framework** | Laravel | 10.x |
| **PHP** | PHP | 8.1+ |
| **Database** | MySQL | 8.0+ |
| **Frontend** | Tailwind CSS | 3.x |
| **JS Runtime** | Vanilla JS | - |
| **Build Tool** | Vite | 5.x |
| **Authentication** | Laravel Fortify | 1.x |
| **API Auth** | Laravel Sanctum | 3.x |
| **PDF** | DomPDF | 2.x |
| **Excel** | PhpSpreadsheet | 5.x |

---

## ❌ TROUBLESHOOTING

### Error: Database Connection Failed
**Problem:** Tidak connect ke MySQL

**Solusi:**
```bash
# Cek apakah MySQL jalan
mysql -u root -p

# Cek kredensial di .env
cat .env | grep DB_

# Pastikan database sudah dibuat
mysql -u root -e "SHOW DATABASES LIKE 'lenbee_local';"
```

### Error: Permission Denied
**Problem:** Tidak bisa write ke storage

**Solusi:**
```bash
# Set permission untuk Laravel
sudo chown -R $(whoami):$(whoami) storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

### Error: Port 8000 Already in Use
**Problem:** Port 8000 sudah dipakai

**Solusi:**
```bash
# Gunakan port lain
php artisan serve --host=127.0.0.1 --port=8080

# Atau kill proses yang pakai port 8000
lsof -ti:8000 | xargs kill -9
```

### Error: Vite Build Failed
**Problem:** Frontend build error

**Solusi:**
```bash
# Clear cache dan rebuild
rm -rf node_modules package-lock.json public/build
npm install
npm run build
```

### Error: Class Not Found
**Problem:** Autoloader tidak up-to-date

**Solusi:**
```bash
composer dump-autoload
php artisan config:clear
php artisan clear-compiled
```

### Error: SQLSTATE[42S02]: Base table not found
**Problem:** Migration belum jalan

**Solusi:**
```bash
php artisan migrate:status
php artisan migrate
```

---

## 📚 COMMANDS CHEATSHEET

```bash
# Database
php artisan migrate              # Run migrations
php artisan migrate:fresh         # Drop & re-migrate
php artisan migrate:rollback      # Rollback last migration
php artisan db:seed              # Seed database

# Cache
php artisan cache:clear          # Clear application cache
php artisan config:cache         # Cache config
php artisan route:cache          # Cache routes
php artisan view:cache           # Cache views
php artisan optimize:clear       # Clear all caches

# Development
php artisan serve                # Start dev server
npm run dev                      # Watch assets
npm run build                    # Build for production

# Testing
./vendor/bin/phpunit             # Run tests
php artisan test --coverage      # Run with coverage

# Debugging
php artisan tinker               # REPL for Laravel
php artisan route:list           # List all routes
php artisan config:cache         # Show config values
```

---

## 🎯 NEXT STEPS

Setelah setup lokal berhasil:

1. **Explore Dashboard** - Login dengan akun test dan jelajahi fitur per role
2. **Cek Dokumentasi** - Baca `README.md` untuk fitur lengkap
3. **Customize** - Sesuaikan warna, logo, dan konten di `config/` dan `resources/`
4. **Develop** - Mulai build fitur baru atau modifikasi existing
5. **Deploy** - Siapkan untuk staging/production (lihat guide deployment)

---

## 📞 SUPPORT

Jika ada masalah:
- Cek log: `storage/logs/laravel.log`
- Debug mode: Set `APP_DEBUG=true` di `.env`
- Clear cache: `php artisan optimize:clear`

---

**Selamat mengembangkan! 🚀**

*Dibuat untuk development lokal Lenbee LMS.*
