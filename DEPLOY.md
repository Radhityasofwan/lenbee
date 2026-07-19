# 🚀 Panduan Deploy — Lenbee LMS ke Hostinger hPanel

**Domain:** `https://lenbee.site`  
**Hosting:** Hostinger Shared Hosting (hPanel)  
**Database:** MySQL via phpMyAdmin  
**Stack:** PHP 8.2+ • Laravel 11 • MySQL • Apache

---

## Daftar Isi

1. [Persiapan Lokal](#1-persiapan-lokal)
2. [Setup Database di Hostinger](#2-setup-database-di-hostinger)
3. [Upload File ke Hostinger](#3-upload-file-ke-hostinger)
4. [Konfigurasi Environment](#4-konfigurasi-environment)
5. [Setup Domain & SSL](#5-setup-domain--ssl)
6. [Build Frontend & Optimasi](#6-build-frontend--optimasi)
7. [Verifikasi & Testing](#7-verifikasi--testing)
8. [Post-Deployment](#8-post-deployment)
9. [Troubleshooting](#9-troubleshooting)

---

## 1. Persiapan Lokal

Jalankan di terminal lokal sebelum upload:

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/lenbee

# 1. Build frontend assets untuk production
npm run build

# 2. Install composer dependencies untuk production
composer install --no-dev --optimize-autoloader --no-interaction

# 3. Generate app key (jika belum)
php artisan key:generate

# 4. Bersihkan cache lokal
php artisan optimize:clear
```

**Yang akan di-upload:** seluruh folder project, **kecuali:**
- `/node_modules/` — tidak diperlukan (sudah di-build)
- `/.git/` — opsional
- `/storage/logs/*` — akan dibuat ulang
- `.env` lokal — akan dibuat baru untuk production

---

## 2. Setup Database di Hostinger

### 2.1 Buat Database via hPanel

1. Login ke **hPanel Hostinger** → **Databases** → **MySQL Databases**
2. Klik **Create New Database**
3. Isi:
   - **Database name:** `u871240427_lenbee` (Hostinger auto-prefix dengan user ID)
   - **Username:** `u871240427_lenbee`
   - **Password:** _(generate password kuat, simpan di password manager)_
4. Klik **Create**

### 2.2 Catat Kredensial Database

Simpan informasi ini — akan digunakan di `.env`:

```
DB_HOST:      127.0.0.1 (atau localhost)
DB_PORT:      3306
DB_DATABASE:  u871240427_lenbee
DB_USERNAME:  u871240427_lenbee
DB_PASSWORD:  (password yang dibuat)
```

### 2.3 Import Struktur Database via phpMyAdmin

1. Buka **phpMyAdmin** dari hPanel
2. Pilih database `u871240427_lenbee`
3. Klik tab **Import**
4. Upload file SQL dump lokal:

```bash
# Export database lokal dulu
mysqldump -u root lenbee_local > lenbee_export.sql
```

5. Klik **Go** untuk import

> **⚠️ Penting:** Hostinger shared hosting **tidak support** `php artisan migrate` langsung. Gunakan phpMyAdmin Import untuk struktur & data database.

---

## 3. Upload File ke Hostinger

### 3.1 Via File Manager (hPanel)

1. Buka **File Manager** di hPanel
2. Navigasi ke `/public_html/`
3. Buat folder: `lenbee` (atau langsung di root)
4. **Upload** seluruh file project (kecuali yang disebut di atas)

> **Rekomendasi struktur:**
> ```
> /public_html/
> └── lenbee.site/       ← isi folder ini = root project Laravel
>     ├── app/
>     ├── bootstrap/
>     ├── config/
>     ├── database/
>     ├── public/         ← document root webserver
>     ├── resources/
>     ├── routes/
>     ├── storage/
>     ├── vendor/
>     ├── .htaccess
>     ├── artisan
>     └── composer.json
> ```

### 3.2 Via FTP (alternatif — lebih cepat untuk file besar)

Gunakan **FileZilla** atau FTP client lain:

```
Host:     ftp.lenie.site (atau IP dari hPanel)
Username: u871240427 (dari hPanel → FTP Accounts)
Password: (password FTP dari hPanel)
Port:     21
```

Upload ke folder yang sama (`/public_html/lenbee.site/` atau `/`).

---

## 4. Konfigurasi Environment

### 4.1 Buat File `.env` Production

Di File Manager hPanel, buat/edit file `.env` di root project:

```env
# ========== App ==========
APP_NAME="LMS Lenbee"
APP_ENV=production
APP_KEY=base64:KLPdYXw64iEk53W5zh7D4xjhzilRY2Q9wRHvMstk77U=
APP_DEBUG=false
APP_URL=https://lenbee.site

# ========== Log ==========
LOG_CHANNEL=stack
LOG_LEVEL=error

# ========== Database (Hostinger) ==========
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=u871240427_lenbee
DB_USERNAME=u871240427_lenbee
DB_PASSWORD=(password_database_anda)

# ========== Cache / Queue / Session ==========
BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_SAME_SITE=lax
SESSION_SECURE_COOKIE=true

# ========== Mail (opsional) ==========
MAIL_MAILER=smtp
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=465
MAIL_USERNAME=noreply@lenbee.site
MAIL_PASSWORD=(password_email)
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS="noreply@lenbee.site"
MAIL_FROM_NAME="LMS Lenbee"
```

### 4.2 Perbedaan Kunci `.env` Production vs Local

| Variable | Local | Production |
|---|---|---|
| `APP_ENV` | `local` | **`production`** |
| `APP_DEBUG` | `true` | **`false`** |
| `APP_URL` | `http://127.0.0.1:8000` | **`https://lenbee.site`** |
| `DB_DATABASE` | `lenbee_local` | **`u871240427_lenbee`** |
| `SESSION_SECURE_COOKIE` | `false` | **`true`** |

### 4.3 Set Permission Storage

Via **File Manager** atau **FTP**, set permission:

```
storage/          → 775
bootstrap/cache/  → 775
public/storage/   → 775 (symlink)
public/build/     → 755
```

---

## 5. Setup Domain & SSL

### 5.1 Point Domain ke Hostinger

1. Buka hPanel → **Domains** → **lenbee.site**
2. Pastikan nameserver mengarah ke Hostinger:
   ```
   ns1.dns-parking.com
   ns2.dns-parking.com
   ```
3. Tunggu propagasi DNS (bisa 1-24 jam, biasanya < 30 menit)

### 5.2 Install SSL Certificate

1. hPanel → **Security** → **SSL**
2. Pilih domain `lenbee.site`
3. Klik **Install** (Hostinger Auto SSL — Let's Encrypt, gratis)
4. Aktifkan **Force HTTPS** — redirect semua HTTP ke HTTPS

### 5.3 Set Document Root

Di hPanel → **Hosting** → **Configure**:

Set document root ke folder `public` Laravel:

```
Document Root: /public_html/lenbee.site/public
```

> **⚠️ Penting:** Document root HARUS mengarah ke folder `/public/` (bukan root project).  
> File `.htaccess` di root project akan redirect otomatis, tapi lebih baik set langsung di hPanel.

---

## 6. Build Frontend & Optimasi

### 6.1 Jika bisa akses SSH (Hostinger SSH Access)

```bash
# SSH ke Hostinger
ssh u871240427@lenbee.site

# Masuk ke folder project
cd /public_html/lenbee.site

# Build ulang (jika perlu)
npm run build

# Optimasi Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# Storage link
php artisan storage:link
```

### 6.2 Jika TIDAK bisa SSH

**Upload hasil build dari lokal.** Setelah `npm run build` di lokal, folder `/public/build/` berisi:

```
public/build/
├── manifest.json
├── assets/
│   ├── app-XXXXXXXX.css      ← 185 KB (23 KB gzip)
│   └── app-lite-XXXXXXXX.js  ← 4 KB (1.6 KB gzip)
```

Upload seluruh isi `/public/build/` ke server.

### 6.3 Clear Cache Manual (tanpa SSH)

Jika tidak bisa SSH, hapus file cache di folder `/bootstrap/cache/` via File Manager:

```
bootstrap/cache/config.php    ← hapus
bootstrap/cache/routes.php    ← hapus
bootstrap/cache/packages.php  ← hapus
bootstrap/cache/services.php  ← hapus
```

Cache akan dibuat ulang otomatis saat aplikasi diakses.

---

## 7. Verifikasi & Testing

### 7.1 Checklist Verifikasi

Buka `https://lenbee.site` dan test:

- [ ] **Welcome page** — tampil dengan desain pastel + pricing cards
- [ ] **Login** (`/login`) — form login berfungsi
- [ ] **Register** (`/register`) — pricing sync + form WhatsApp
- [ ] **Admin login** — `admin@example.com` / `password`
- [ ] **Admin dashboard** — KPI cards + grafik + tenant list
- [ ] **Owner login** — `owner@example.com` / `password`
- [ ] **Teacher login** — `teacher@example.com` / `password`
- [ ] **Student login** — `student@example.com` / `password`
- [ ] **Parent login** — `orangtua@lenbee.com` / `password`
- [ ] **CSS/JS loading** — tidak ada console error
- [ ] **Font Quicksand** — bunny.net CDN terload
- [ ] **SVG icons** — sidebar + UI icons terender
- [ ] **HTTPS** — gembok hijau di browser
- [ ] **Mobile responsive** — test di Chrome DevTools mobile view

### 7.2 Test Cepat via Terminal

```bash
# Test welcome page
curl -I https://lenbee.site

# Test login
curl -I https://lenbee.site/login

# Test asset loading
curl -I https://lenbee.site/build/assets/app-XXXXXXXX.css
```

---

## 8. Post-Deployment

### 8.1 Ganti Password Default — WAJIB!

Setelah deploy, **SEGERA ganti semua password**:

| User | Email | Password Default |
|---|---|---|
| System Admin | `admin@example.com` | `password` |
| Owner | `owner@example.com` | `password` |
| Teacher | `teacher@example.com` | `password` |
| Student | `student@example.com` | `password` |
| Parent | `orangtua@lenbee.com` | `password` |

Login sebagai admin, buka **Users** → edit masing-masing user → ganti password.

### 8.2 Setup Email (Opsional)

Untuk fitur reset password & verifikasi email:

1. hPanel → **Emails** → **Create Email Account**
2. Buat: `noreply@lenbee.site`
3. Update `.env` dengan kredensial email SMTP
4. Test: klik "Lupa Password" di halaman login

### 8.3 Monitoring

- **Error log:** `storage/logs/laravel.log` — cek berkala via File Manager
- **hPanel Logs:** hPanel → **Advanced** → **Error Logs**
- **Disk usage:** hPanel → **Dashboard** → lihat usage

### 8.4 Backup Rutin

```bash
# Via phpMyAdmin: Export database setiap minggu
# Via File Manager: Download zip folder project setiap bulan
```

---

## 9. Troubleshooting

### 9.1 Halaman Putih / 500 Error

**Penyebab:** `.env` tidak terbaca atau permission salah.

**Solusi:**
1. Cek `storage/logs/laravel.log` via File Manager
2. Pastikan `.env` ada di root project
3. Set `APP_DEBUG=true` sementara untuk lihat error detail (jangan lupa matikan lagi)
4. Cek permission `storage/` & `bootstrap/cache/` = 775

### 9.2 CSS/JS Tidak Loading

**Penyebab:** Asset build tidak terupload atau path salah.

**Solusi:**
1. Cek folder `public/build/` ada di server
2. Cek `public/build/manifest.json` — harus ada mapping asset
3. Jika menggunakan custom domain, pastikan `APP_URL` benar
4. Clear browser cache (Ctrl+Shift+R)

### 9.3 Redirect Loop / 404 Semua Halaman

**Penyebab:** `.htaccess` tidak berfungsi atau mod_rewrite mati.

**Solusi:**
1. Pastikan file `.htaccess` di root project ADA
2. Pastikan file `public/.htaccess` ADA
3. Di hPanel, pastikan Apache `mod_rewrite` enabled
4. Coba akses `https://lenbee.site/public/` — jika berfungsi, masalah di .htaccess root

### 9.4 Database Connection Error

**Penyebab:** Kredensial database salah.

**Solusi:**
1. Double-check `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
2. Hostinger biasanya menggunakan `DB_HOST=127.0.0.1` (bukan `localhost`)
3. Cek apakah user database sudah di-assign ke database via hPanel

### 9.5 403 Access Denied

**Penyebab:** User tidak punya tenant_id atau role tidak sesuai.

**Solusi:**
1. User yang login HARUS punya `tenant_id` (kecuali system_admin)
2. Cek halaman error 403 — akan menampilkan instruksi spesifik
3. Via phpMyAdmin, pastikan user punya `tenant_id` yang valid

### 9.6 Icons Tidak Muncul / Ukuran Salah

**Penyebab:** Browser cache versi lama.

**Solusi:**
1. Hard refresh: Ctrl+Shift+R (Windows) / Cmd+Shift+R (Mac)
2. Clear browser cache untuk `lenbee.site`
3. Cek Network tab — file CSS harus versi terbaru (hash berbeda)

### 9.7 SSL / HTTPS Tidak Aktif

**Penyebab:** SSL belum terinstall atau propagasi DNS belum selesai.

**Solusi:**
1. Tunggu 1-24 jam setelah setup domain
2. hPanel → SSL → klik "Install" / "Renew"
3. Aktifkan "Force HTTPS" di hPanel
4. Cek di https://www.sslshopper.com/ssl-checker.html

---

## 📋 Quick Reference

| Item | Value |
|---|---|
| **Domain** | `https://lenbee.site` |
| **Document Root** | `/public_html/lenbee.site/public` |
| **PHP Version** | 8.2 atau 8.3 |
| **Database Host** | `127.0.0.1` |
| **phpMyAdmin** | hPanel → Databases → phpMyAdmin |
| **Admin Login** | `admin@example.com` / `password` |
| **Error Log** | `storage/logs/laravel.log` |

---

## 🔐 Keamanan

- ✅ CSRF protection — semua form
- ✅ Role middleware — 5 role terpisah
- ✅ Tenant scope — data isolasi per lembaga
- ✅ `.env` secured — `.htaccess` memblokir akses
- ✅ `APP_DEBUG=false` — error tidak exposed
- ✅ HTTPS forced — semua traffic encrypted
- ✅ Session secure cookie — hanya via HTTPS

---

**Deploy selesai?** Buka `https://lenbee.site` dan login dengan akun admin untuk mulai mengelola platform. 🎉
