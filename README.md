# 🐝 Lenbee LMS — Platform Pendidikan Modern

**Learning Management System** all-in-one untuk e-course, lembaga privat, kursus online, dan tutor perorangan. Dirancang dengan nuansa ceria pendidikan anak, performa tinggi, dan UI/UX modern.

---

## 📋 Daftar Isi

1. [Ikhtisar](#-ikhtisar)
2. [Tech Stack](#-tech-stack)
3. [Instalasi & Setup](#-instalasi--setup)
4. [Arsitektur](#-arsitektur)
5. [Design System](#-design-system)
6. [Role & Onboarding](#-role--onboarding)
   - [System Admin](#1-system-admin)
   - [Owner / Admin](#2-owner--admin-pemilik-lembaga)
   - [Teacher](#3-teacher-pengajar)
   - [Student](#4-student-peserta--murid)
   - [Parent](#5-parent-orang-tua)
7. [Akses per Role](#-ringkasan-akses-per-role)
8. [Error Pages](#-error-pages)
9. [Performa](#-performa)
10. [Akun Test](#-akun-test)

---

## 🎯 Ikhtisar

Lenbee menggantikan Google Drive & grup WhatsApp yang berantakan dengan satu platform terpadu:

- **Manajemen Kelas** — Program, Classroom, Materi tersusun rapi
- **Assignment Builder** — Kuis pilihan ganda, benar-salah, mencocokkan, esai
- **Gamifikasi** — Misi Belajar, lencana, progress bar
- **Sertifikat Otomatis** — PDF ber-QR Code, terbit saat siswa lulus
- **Invoice & Tagihan** — Kirim tagihan, pantau status, reminder WhatsApp
- **Multi-Tenant** — Data terisolasi per lembaga, dasbor Super Admin lintas cabang
- **5 Role** — System Admin, Owner, Teacher, Student, Parent

---

## 💻 Tech Stack

| Layer | Teknologi |
|---|---|
| **Framework** | Laravel 11 |
| **PHP** | 8.2+ |
| **Database** | MySQL 8 (via XAMPP) |
| **Frontend** | Tailwind CSS 3 + Vanilla JS |
| **Build** | Vite 5 |
| **Font** | Quicksand (bunny.net CDN) |
| **Icons** | Lucide-style SVG (inline, colorful) |
| **JS Runtime** | Vanilla JS (~4 KB) — tidak ada Alpine.js, Turbo, Axios |

---

## 🚀 Instalasi & Setup

### Prasyarat
- PHP 8.2+
- MySQL / MariaDB
- Composer
- Node.js 18+

### Quick Start (Lokal — XAMPP)

```bash
# 1. Clone & masuk direktori
cd /Applications/XAMPP/xamppfiles/htdocs/lenbee

# 2. Install dependencies
composer install
npm install

# 3. Setup environment
cp .env.example .env
# Sesuaikan DB_DATABASE, DB_USERNAME, DB_PASSWORD

# 4. Generate app key
php artisan key:generate

# 5. Buat database
mysql -u root -e "CREATE DATABASE lenbee_local CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 6. Jalankan migrasi & seeder
php artisan migrate --seed

# 7. Build frontend assets
npm run build

# 8. Jalankan development server
php artisan serve --host=127.0.0.1 --port=8000
```

Buka **http://127.0.0.1:8000** di browser.

### Environment Variables Penting

```env
APP_NAME="LMS Lenbee"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lenbee_local
DB_USERNAME=root
DB_PASSWORD=
```

---

## 🏗️ Arsitektur

### Middleware Chain

```
Request → auth → verified → role:{role} → tenant.scope → Controller
```

| Middleware | Fungsi |
|---|---|
| `auth` | User harus login |
| `verified` | Email harus terverifikasi |
| `role:system_admin` | Hanya System Admin |
| `role:owner,admin` | Owner atau Admin |
| `role:teacher` | Hanya Teacher |
| `role:student` | Hanya Student |
| `role:parent` | Hanya Parent |
| `tenant.scope` | User harus terhubung ke tenant (kecuali System Admin) |

### Struktur Route

| Role | Prefix URL | Route Name Prefix |
|---|---|---|
| System Admin | `/admin/*` | `admin.` |
| Owner | `/owner/*` | `owner.` |
| Teacher | `/teacher/*` | `teacher.` |
| Student | `/student/*` | `student.` |
| Parent | `/parent/*` | `parent.` |
| Shared | `/dashboard`, `/profile` | `dashboard`, `profile.` |

### Struktur View

```
resources/views/
├── admin/           # 14 views — System Admin
├── owner/           # 23 views — Owner/Admin
├── teacher/         # 30 views — Teacher
├── student/         # 18 views — Student
├── parent/          # 6 views — Parent
├── layouts/         # 13 files — Layout + Navigation per role
├── components/      # 24 files — Reusable Blade components
├── partials/        # Shared partials + Design system
├── auth/            # Login, Register, Forgot password
├── errors/          # 403, 404, 500 custom pages
├── dashboard/       # Generic dashboard (legacy)
└── profile/         # Profile management
```

---

## 🎨 Design System

### Color Palette — Pastel Ceria Anak

| Nama | Hex | CSS Variable |
|---|---|---|
| Coral | `#FF6B6B` | `--coral` |
| Sky Blue | `#4ECDC4` | `--sky` |
| Sunny Yellow | `#FFE66D` | `--sun` |
| Mint Green | `#A8E6CF` | `--mint` |
| Lavender | `#C3AED6` | `--lavender` |
| Peach | `#FFB347` | `--peach` |
| Pink | `#FF85A2` | `--pink` |

### Font
**Quicksand** (500, 600, 700) — rounded, child-friendly, nyaman dibaca. Loaded via bunny.net CDN dengan `display=swap`.

### Cards — 9 Variants

| Class | Border | Efek |
|---|---|---|
| `.card-soft` | 2px solid #f0ece6 | Rainbow top bar on hover |
| `.card-dashed` | 2.5px dashed | Playful, secondary content |
| `.card-doodle` | 2px solid + irregular radius | Hand-drawn feel |
| `.card-stitched` | 3px dashed + outline | Sewing/notebook effect |
| `.card-gamify` | 2px solid + gold glow | Achievement feel |
| `.card-paper` | 1.5px solid + grid lines | Notebook texture |
| `.card-sticky` | 1px yellow + tilt | Sticky note |
| `.card-pill` | 2px solid + super rounded | CTAs |
| `.card-bento` | 2px solid + soft shadow | Dashboard blocks |

### Backgrounds — 6 Variants

| Variant | Pattern |
|---|---|
| `dots` | Polka dot matrix |
| `grid` | Garis grid notebook |
| `confetti` | Partikel warna pastel |
| `organic` | Blob shapes besar |
| `geometric` | Border shapes rotate |
| `minimal` | Gradient subtle |

### Icons
30+ Lucide-style SVG icons via `<x-icon>` Blade component. 12 color variants. Stroke-based, rounded caps, 24×24 viewBox.

### Reusable Components

```blade
{{-- Card with variant --}}
<x-card variant="dashed" title="Judul" icon="schedule" iconColor="peach">
    <p>Content...</p>
</x-card>

{{-- Background decoration --}}
@include('partials.design.bg-decoration', ['variant' => 'confetti'])

{{-- Section header --}}
<x-design.section-header title="Daftar" subtitle="Deskripsi" badge="12 Aktif" badgeColor="sky">
    <x-slot:actions><a href="#">Tambah</a></x-slot:actions>
</x-design.section-header>

{{-- Empty state --}}
<x-design.empty-state icon="📚" title="Belum ada materi" action="Buat Materi" url="..." />
```

### CSS Utilities

| Class | Fungsi |
|---|---|
| `.hover-bounce` | Spring bounce on hover |
| `.shimmer` | Rainbow sweep animation |
| `.animate-pop` | Pop-in entrance |
| `.pulse-glow` | Pulsing glow shadow |
| `.border-rainbow` | Animated rainbow border |
| `.btn-creative` | 4 color variants |
| `.badge-pill` | 7 color variants |
| `.progress-playful` | Rainbow progress bar |
| `.xp-counter` | XP badge |
| `.achievement-star` | Achievement icon |

---

## 👥 Role & Onboarding

### 1. System Admin

**Akses:** Seluruh sistem. Tidak terikat tenant. Bisa impersonasi user.

**Login:** `admin@example.com` / `password`

**Dashboard:**
- 4 KPI Cards: Tenant Aktif, Pengguna Aktif, Pendapatan Bulan, Total Pengguna
- Grafik Pertumbuhan Tenant (Harian/Bulanan/Tahunan)
- Distribusi Role Pengguna (Doughnut Chart)
- Daftar Tenant Terbaru

**Menu:**
| Menu | Fungsi |
|---|---|
| 📊 Dashboard | Ringkasan sistem |
| 🏢 Tenants | CRUD lembaga, toggle status aktif/nonaktif |
| 👥 Users | CRUD semua user, toggle status, impersonasi |
| 🏫 Classrooms | Kelola semua kelas lintas tenant |
| 📈 Reports | Ringkasan + Export |
| 📋 Audit Log | Riwayat aktivitas semua user |

**Flow Setup:**
1. **Buat Tenant** — isi nama, domain, database
2. **Buat User** — assign role (Owner/Admin) dan tenant_id
3. Owner yang sudah dibuat bisa login dan mengelola lembaganya sendiri
4. Admin bisa impersonasi Owner untuk bantuan troubleshooting

---

### 2. Owner / Admin (Pemilik Lembaga)

**Akses:** Semua data dalam satu tenant. Mengelola guru, siswa, orang tua, program, kelas, invoice, keuangan.

**Login:** `owner@example.com` / `password`

**Dashboard:**
- 6 KPI Cards: Total Guru, Total Siswa, Program Aktif, Invoice Pending, Pendapatan Bulan, Total Pendapatan
- Daftar Siswa Terbaru
- Jadwal Mendatang

**Menu:**
| Menu | Fungsi |
|---|---|
| 📊 Dashboard | Ringkasan lembaga |
| 👩‍🏫 Teachers | CRUD guru, toggle status |
| 🎒 Students | CRUD siswa, assign orang tua |
| 👨‍👩‍👧 Parents | CRUD orang tua, assign anak |
| 📚 Programs | CRUD program, bulk actions |
| 🏫 Classrooms | CRUD kelas, kelola anggota |
| 🎓 Certificates | Kelola sertifikat |
| 💰 Invoices | Buat tagihan, kirim pengingat, tandai lunas |
| 📈 Reports | Laporan keuangan & operasional |
| ⚙️ Settings | Profil lembaga, logo |

**Flow Setup:**
1. **Buat Program** — nama, level, deskripsi
2. **Buat Teacher** — assign ke program
3. **Buat Student** — assign ke program & classroom
4. **Buat Parent** (opsional) — hubungkan ke student
5. **Buat Classroom** — gabungkan program + teacher + students
6. **Buat Invoice** — tagih siswa/orang tua

---

### 3. Teacher (Pengajar)

**Akses:** Program yang diampu, materi, tugas, jadwal, siswa dalam tenant-nya.

**Login:** `teacher@example.com` / `password`

**Dashboard:**
- Hero Banner: "Selamat Datang" + 4 mini KPI
- Kelas Mendatang
- Pengumpulan Tugas Terbaru
- Quick Actions: Buat Tugas, Jadwal Baru, Kelola Program

**Menu:**
| Menu | Fungsi |
|---|---|
| 📊 Dashboard | Ringkasan mengajar |
| 📚 Programs | Lihat program yang diampu |
| 📖 Materials | Upload PDF, video link, dokumen |
| 📝 Assignments | Buat & kelola tugas/ujian |
| 📅 Schedules | Atur jadwal kelas |
| 🏫 Classrooms | Kelola kelas |
| 🎒 Students | Lihat siswa, progres, nilai |
| 🎓 Certificates | Terbitkan sertifikat |
| 📈 Reports | Laporan mengajar |

**Flow Mengajar:**
1. **Upload Materi** → pilih program → upload file
2. **Buat Tugas** → Assignment Builder → pilih tipe soal → set due date
3. **Atur Jadwal** → tentukan waktu kelas
4. **Periksa Tugas** → buka submissions → nilai esai (PG otomatis)
5. **Pantau Siswa** → lihat progres & nilai per siswa
6. **Terbitkan Sertifikat** → untuk siswa yang lulus

---

### 4. Student (Peserta / Murid)

**Akses:** Program yang diikuti, materi, tugas, jadwal, progres, nilai, sertifikat, invoice.

**Login:** `student@example.com` / `password`

**Dashboard:**
- Progress Bar: Level + persentase
- XP Counter
- 3 Mini KPI: Program, Tugas Aktif, Jadwal
- Tugas Aktif dengan tombol "Kerjakan"
- Jadwal Mendatang
- Materi Terbaru
- Nilai Terbaru

**Menu:**
| Menu | Fungsi |
|---|---|
| 🏠 Beranda | Dashboard home |
| 🏫 Kelas | Lihat classroom |
| 📚 Program | Lihat program yang diikuti |
| 📖 Materi | Akses & baca materi |
| 📝 Tugas | Kerjakan tugas/ujian |
| 📅 Jadwal | Lihat jadwal kelas |
| 🏆 Progres | Misi belajar & lencana |
| 📈 Nilai | Lihat hasil ujian |
| 🎓 Sertifikat | Unduh sertifikat |
| 💰 Invoice | Lihat tagihan |

**Flow Belajar:**
1. **Lihat Program** → cek materi yang tersedia
2. **Akses Materi** → baca/streaming konten
3. **Kerjakan Tugas** → klik "Kerjakan" → submit jawaban
4. **Cek Nilai** → lihat hasil di Scores
5. **Pantau Progres** → kumpulkan lencana Misi Belajar
6. **Unduh Sertifikat** → jika sudah lulus

**Mobile:** Bottom navigation bar dengan 5 item utama (Beranda, Program, Tugas, Progres, Kelas).

---

### 5. Parent (Orang Tua)

**Akses:** Memantau perkembangan anak — jadwal, nilai, progres, invoice.

**Login:** `orangtua@lenbee.com` / `password`

**Dashboard:**
- 3 Mini KPI: Jumlah Anak, Jadwal, Sertifikat
- Daftar Anak — klik untuk detail
- Jadwal Mendatang
- Nilai Terbaru
- Invoice

**Menu:**
| Menu | Fungsi |
|---|---|
| 📊 Dashboard | Ringkasan anak |
| 👶 Children | Detail per anak |
| 💰 Invoices | Lihat tagihan |

**Flow Monitoring:**
1. **Dashboard** → lihat ringkasan semua anak
2. **Klik Anak** → detail: progres, nilai, jadwal
3. **Invoice** → pantau & bayar tagihan

---

## 📊 Ringkasan Akses per Role

| Fitur | Admin | Owner | Teacher | Student | Parent |
|---|---|---|---|---|---|
| Manajemen Tenant | ✅ | — | — | — | — |
| Manajemen User (semua) | ✅ | — | — | — | — |
| Manajemen User (tenant) | ✅ | ✅ | — | — | — |
| Program & Kelas | ✅ | ✅ | ✅ | ✅ (lihat) | — |
| Upload Materi | ✅ | ✅ | ✅ | — | — |
| Akses Materi | ✅ | ✅ | ✅ | ✅ | — |
| Buat & Nilai Tugas | ✅ | ✅ | ✅ | — | — |
| Kerjakan Tugas | — | — | — | ✅ | — |
| Atur Jadwal | ✅ | ✅ | ✅ | — | — |
| Lihat Jadwal | ✅ | ✅ | ✅ | ✅ | ✅ |
| Progres & Misi | — | — | — | ✅ | ✅ |
| Nilai | ✅ | ✅ | ✅ (input) | ✅ (lihat) | ✅ (lihat) |
| Sertifikat | ✅ | ✅ | ✅ (terbitkan) | ✅ (unduh) | ✅ (lihat) |
| Invoice | ✅ | ✅ (buat) | — | ✅ (lihat) | ✅ (lihat) |
| Laporan | ✅ | ✅ | ✅ | — | — |
| Audit Log | ✅ | — | — | — | — |
| Impersonasi User | ✅ | — | — | — | — |

---

## ❌ Error Pages

Halaman error didesain informatif dengan **penyebab & solusi spesifik** agar pengguna awam paham:

| Kode | Tema Warna | Fitur |
|---|---|---|
| **403** | Coral (Akses Ditolak) | Deteksi otomatis: pesan tenant vs permission, solusi langkah-demi-langkah |
| **404** | Sky (Tidak Ditemukan) | Link cepat ke beranda & login |
| **500** | Peach (Server Error) | Pesan tenang, tidak menakutkan |

---

## ⚡ Performa

| Metric | Value |
|---|---|
| **CSS Bundle** | 185 KB → 23 KB gzip |
| **JS Bundle** | 4.1 KB → 1.6 KB gzip |
| **Total Transfer** | ~25 KB gzip |
| **First Load** | < 0.5s (localhost) |
| **Cached Load** | < 0.05s |
| **Total Views** | 154 — semua compile clean |
| **Zero Framework Deps** | Tidak ada Alpine.js, Turbo, Axios, Livewire |

### Optimasi Kunci
- Vanilla JS (~4 KB) menggantikan Alpine.js + Turbo + Axios + Flatpickr bundle (~148 KB)
- System font stack + Quicksand (1 CDN request)
- CSS-only animations & decorative elements
- Dark mode classes dihapus (mengurangi ~40% CSS)
- Backdrop-filter & glass morphism diganti solid pastel colors
- SVG icons inline (zero HTTP requests)

---

## 🔑 Akun Test

Semua password: **`password`**

| Role | Email | Tenant |
|---|---|---|
| System Admin | `admin@example.com` | — |
| Owner | `owner@example.com` | lenbee |
| Teacher | `teacher@example.com` | lenbee |
| Student | `student@example.com` | lenbee |
| Parent | `orangtua@lenbee.com` | lenbee |

---

**Dibangun dengan ❤️ untuk pendidikan modern.**

© 2026 Lenbee LMS. MIT License.
