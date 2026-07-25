<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use App\Models\AppSetting;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share app meta (PWA + branding) to all views
        try {
            $logoPath    = AppSetting::get('app_logo_path');
            $faviconPath = AppSetting::get('app_favicon_path');
            $icon192Path = AppSetting::get('app_icon_192_path');
            $icon512Path = AppSetting::get('app_icon_512_path');

            View::share('appMeta', [
                'name'        => AppSetting::get('app_name', 'LMS Lenbee'),
                'short_name'  => AppSetting::get('app_short_name', 'Lenbee'),
                'description' => AppSetting::get('app_description', 'Platform Belajar Digital'),
                'theme_color' => AppSetting::get('app_theme_color', '#D4A870'),
                'bg_color'    => AppSetting::get('app_bg_color', '#F7F2EC'),
                'logo_url'    => $logoPath    ? asset('storage/' . $logoPath)    : null,
                'favicon_url' => $faviconPath ? asset('storage/' . $faviconPath) : null,
                'icon_192_url'=> $icon192Path ? asset('storage/' . $icon192Path) : url('/icons/icon-192.png'),
                'icon_512_url'=> $icon512Path ? asset('storage/' . $icon512Path) : url('/icons/icon-512.png'),
            ]);
        } catch (\Throwable $e) {
            // DB not ready (e.g. during migrations) — use safe defaults
            View::share('appMeta', [
                'name' => 'LMS Lenbee', 'short_name' => 'Lenbee',
                'description' => 'Platform Belajar Digital',
                'theme_color' => '#D4A870', 'bg_color' => '#F7F2EC',
                'logo_url' => null, 'favicon_url' => null,
                'icon_192_url' => url('/icons/icon-192.png'),
                'icon_512_url' => url('/icons/icon-512.png'),
            ]);
        }

        /**
         * View composer untuk menginjeksi Quick Actions berbasis role.
         * Berlaku otomatis pada komponen: resources/views/components/quick-actions.blade.php
         */
        View::composer('components.quick-actions', function ($view) {
            $user = Auth::user();

            // Normalisasi role (string atau BackedEnum)
            $roleRaw = $user?->role;
            if ($roleRaw instanceof \BackedEnum) {
                $role = strtolower((string) $roleRaw->value);
            } else {
                $role = strtolower((string) $roleRaw);
            }

            $items = [];
            $title = 'Quick actions';

            // Helper add item (hanya jika route ada)
            $add = function (&$arr, string $label, string $route, array $params = [], ?string $icon = null, ?string $iconClass = null) {
                if (Route::has($route)) {
                    $arr[] = [
                        'label'  => $label,
                        'route'  => $route,
                        'params' => $params,
                        'icon'   => $icon,       // raw SVG string (opsional)
                        'class'  => $iconClass,  // util class icon (opsional)
                    ];
                }
            };

            // Ikon kecil (raw SVG) - warna diatur di class opsional
            $svg = [
                'plus' => '<svg class="w-4 h-4 %s" viewBox="0 0 24 24" fill="currentColor"><path d="M11 11V5h2v6h6v2h-6v6h-2v-6H5v-2h6Z"/></svg>',
                'file' => '<svg class="w-4 h-4 %s" viewBox="0 0 24 24" fill="currentColor"><path d="M6 2h12v2H6V2ZM4 6h16v12H4V6Zm2 2v8h12V8H6Z"/></svg>',
                'task' => '<svg class="w-4 h-4 %s" viewBox="0 0 24 24" fill="currentColor"><path d="M7 17h10v2H7v-2Zm0-8h10v6H7V9Zm0-6h10v4H7V3Z"/></svg>',
                'user' => '<svg class="w-4 h-4 %s" viewBox="0 0 24 24" fill="currentColor"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3ZM8 11c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3Zm0 2c-2.67 0-8 1.34-8 4v2h10v-2c0-1.51.78-2.83 2-3.74C11.08 12.5 9.64 13 8 13Zm8 0c-.74 0-1.44.09-2.08.24 1.24.91 2.08 2.26 2.08 3.76v2h8v-2c0-2.66-5.33-4-8-4Z"/></svg>',
                'prog' => '<svg class="w-4 h-4 %s" viewBox="0 0 24 24" fill="currentColor"><path d="M3 5h18v4H3V5Zm0 6h12v4H3v-4Zm0 6h18v2H3v-2Z"/></svg>',
                'chart'=> '<svg class="w-4 h-4 %s" viewBox="0 0 24 24" fill="currentColor"><path d="M3 13h4V3H3v10Zm6 8h4V3H9v18Zm6-4h4V3h-4v14Z"/></svg>',
                'exp'  => '<svg class="w-4 h-4 %s" viewBox="0 0 24 24" fill="currentColor"><path d="M5 20h14v-2H5v2ZM12 2l4 4h-3v6h-2V6H8l4-4Z"/></svg>',
                'view' => '<svg class="w-4 h-4 %s" viewBox="0 0 24 24" fill="currentColor"><path d="M12 5C7 5 2.73 8.11 1 12c1.73 3.89 6 7 11 7s9.27-3.11 11-7c-1.73-3.89-6-7-11-7Zm0 12a5 5 0 1 1 .001-10.001A5 5 0 0 1 12 17Z"/></svg>',
                'clock'=> '<svg class="w-4 h-4 %s" viewBox="0 0 24 24" fill="currentColor"><path d="M12 1.999a10 10 0 1 0 .001 20.001A10 10 0 0 0 12 2Zm1 10.59V7h-2v7l6 3.5.97-1.73L13 12.59Z"/></svg>',
                'pay'  => '<svg class="w-4 h-4 %s" viewBox="0 0 24 24" fill="currentColor"><path d="M21 7H3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h18a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2Zm0 2v2H3V9h18ZM3 15v-2h10v2H3Z"/></svg>',
            ];

            // Helper untuk memasang ikon default + warna
            $icon = function (string $key, string $colorClass) use ($svg) {
                $tpl = $svg[$key] ?? $svg['plus'];
                return sprintf($tpl, $colorClass);
            };

            // === Role-based items ===
            switch ($role) {
                case 'system_admin':
                    $title = 'Admin • Quick actions';
                    $add($items, 'Tenant Baru', 'admin.tenants.create', [], $icon('prog', 'text-brand-600'), 'text-brand-600');
                    $add($items, 'Tambah User', 'admin.users.create', [], $icon('user', 'text-emerald-500'), 'text-emerald-500');
                    $add($items, 'Laporan (Export)', 'admin.reports.export', [], $icon('exp', 'text-accent-500'), 'text-accent-500');
                    break;

                case 'admin':
                case 'owner':
                    $title = 'Owner • Quick actions';
                    $add($items, 'Program Baru', 'owner.programs.create', [], $icon('prog', 'text-brand-600'), 'text-brand-600');
                    $add($items, 'Tambah Guru', 'owner.teachers.create', [], $icon('user', 'text-indigo-500'), 'text-indigo-500');
                    $add($items, 'Tambah Siswa', 'owner.students.create', [], $icon('user', 'text-rose-500'), 'text-rose-500');
                    $add($items, 'Export Keuangan', 'owner.finances.export', [], $icon('exp', 'text-accent-500'), 'text-accent-500');
                    $add($items, 'Export Laporan', 'owner.reports.export', [], $icon('exp', 'text-amber-500'), 'text-amber-500');
                    break;

                case 'teacher':
                    $title = 'Teacher • Quick actions';
                    $add($items, 'Buat Tugas', 'teacher.assignments.create', [], $icon('task', 'text-accent-500'), 'text-accent-500');
                    $add($items, 'Upload Materi', 'teacher.materials.create', [], $icon('file', 'text-secondary-500'), 'text-secondary-500');
                    $add($items, 'Buat Program', 'teacher.programs.create', [], $icon('prog', 'text-brand-600'), 'text-brand-600');
                    $add($items, 'Buat Jadwal', 'teacher.schedules.create', [], $icon('clock', 'text-sky-500'), 'text-sky-500');
                    break;

                case 'student':
                    $title = 'Student • Quick actions';
                    // Aksi cepat bersifat navigasi ke index (sesuai route yang ada)
                    $add($items, 'Lihat Program', 'student.programs.index', [], $icon('view', 'text-brand-600'), 'text-brand-600');
                    $add($items, 'Materi Terbaru', 'student.materials.index', [], $icon('file', 'text-secondary-500'), 'text-secondary-500');
                    $add($items, 'Tugas Aktif', 'student.assignments.index', [], $icon('task', 'text-accent-500'), 'text-accent-500');
                    $add($items, 'Jadwal', 'student.schedules.index', [], $icon('clock', 'text-sky-500'), 'text-sky-500');
                    break;

                case 'parent':
                    $title = 'Parent • Quick actions';
                    $add($items, 'Daftar Anak', 'parent.children.index', [], $icon('view', 'text-brand-600'), 'text-brand-600');
                    // Rute detail butuh {student} (dinamis), jadi kita hanya tampilkan entry-level yang aman.
                    break;

                default:
                    // Guest / tidak teridentifikasi — biarkan kosong
                    break;
            }

            // Suntikkan ke komponen (akan dipakai jika tidak override :items)
            $view->with('items', $items);
            $view->with('title', $title);
        });


                    View::composer('components.topbar-search', function ($view) {
            $u = Auth::user();
            $roleRaw = $u?->role;
            $role = $roleRaw instanceof \BackedEnum
                ? strtolower((string)$roleRaw->value)
                : strtolower((string)$roleRaw);

            // Generator URL aman (tidak 404 kalau nama route tersedia)
            $searchUrl = function (string $term): string {
                return Route::has('search')
                    ? route('search', ['q' => $term])
                    : url('/search?q=' . urlencode($term));
            };

            $push = function (array &$arr, string $label, string $href, string $dotClass) {
                $arr[] = ['label' => $label, 'href' => $href, 'dot' => $dotClass];
            };

            $sug = [];

            switch ($role) {
                case 'system_admin':
                    $push($sug, 'Program populer',              $searchUrl('program'), 'bg-brand-500');
                    $push($sug, 'Materi terbaru',               $searchUrl('materi'),  'bg-rose-500');
                    $push($sug, 'Tugas mendekati deadline',     $searchUrl('tugas'),    'bg-amber-500');
                    if (Route::has('admin.tenants.index')) $push($sug, 'Lihat Tenants', route('admin.tenants.index'), 'bg-sky-500');
                    if (Route::has('admin.users.index'))   $push($sug, 'Lihat Users',   route('admin.users.index'),   'bg-emerald-500');
                    break;

                case 'admin':
                case 'owner':
                    $push($sug, 'Program populer',              $searchUrl('program'), 'bg-brand-500');
                    if (Route::has('owner.programs.index')) $push($sug, 'Kelola Program', route('owner.programs.index'), 'bg-indigo-500');
                    if (Route::has('owner.teachers.index')) $push($sug, 'Daftar Guru',    route('owner.teachers.index'), 'bg-violet-500');
                    if (Route::has('owner.students.index')) $push($sug, 'Daftar Siswa',   route('owner.students.index'), 'bg-rose-500');
                    if (Route::has('owner.finances.index')) $push($sug, 'Keuangan',       route('owner.finances.index'), 'bg-amber-500');
                    break;

                case 'teacher':
                    $push($sug, 'Materi terbaru',               $searchUrl('materi'), 'bg-secondary-500');
                    $push($sug, 'Tugas mendekati deadline',     $searchUrl('tugas'),   'bg-amber-500');
                    if (Route::has('teacher.materials.index'))   $push($sug, 'Semua Materi',    route('teacher.materials.index'),   'bg-sky-500');
                    if (Route::has('teacher.assignments.index')) $push($sug, 'Tugas Saya',      route('teacher.assignments.index'), 'bg-accent-500');
                    if (Route::has('teacher.schedules.index'))   $push($sug, 'Jadwal Mengajar', route('teacher.schedules.index'),   'bg-emerald-500');
                    if (Route::has('teacher.students.index'))    $push($sug, 'Daftar Siswa',    route('teacher.students.index'),    'bg-rose-500');
                    break;

                case 'student':
                    $push($sug, 'Program populer',              $searchUrl('program'), 'bg-brand-500');
                    if (Route::has('student.programs.index'))    $push($sug, 'Program Saya',   route('student.programs.index'),   'bg-indigo-500');
                    if (Route::has('student.materials.index'))   $push($sug, 'Materi Terbaru', route('student.materials.index'),  'bg-secondary-500');
                    if (Route::has('student.assignments.index')) $push($sug, 'Tugas Aktif',    route('student.assignments.index'),'bg-amber-500');
                    if (Route::has('student.schedules.index'))   $push($sug, 'Jadwal',         route('student.schedules.index'),  'bg-sky-500');
                    if (Route::has('student.scores.index'))      $push($sug, 'Nilai',          route('student.scores.index'),     'bg-emerald-500');
                    break;

                case 'parent':
                    if (Route::has('parent.children.index'))     $push($sug, 'Daftar Anak',     route('parent.children.index'), 'bg-brand-500');
                    break;

                default:
                    $push($sug, 'Program populer',              $searchUrl('program'), 'bg-brand-500');
                    $push($sug, 'Materi terbaru',               $searchUrl('materi'),  'bg-rose-500');
                    break;
            }

            $view->with('suggestions', $sug);
        });
    }
}
