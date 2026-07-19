<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class SearchController extends Controller
{
    public function index(Request $req)
    {
        $q = trim((string)$req->query('q', ''));
        $user = Auth::user();
        $roleRaw = $user?->role;
        $role = $roleRaw instanceof \BackedEnum ? strtolower((string)$roleRaw->value) : strtolower((string)$roleRaw);

        // Normalisasi kata kunci ringkas kita
        $key = strtolower($q);
        if (str_contains($key, 'materi'))   $key = 'materi';
        if (str_contains($key, 'program'))  $key = 'program';
        if (str_contains($key, 'tugas'))    $key = 'tugas';
        if (str_contains($key, 'jadwal'))   $key = 'jadwal';
        if (str_contains($key, 'user'))     $key = 'users';
        if (str_contains($key, 'tenant'))   $key = 'tenants';
        if (str_contains($key, 'laporan'))  $key = 'reports';

        // Pemetaan ringan per role -> route
        $map = match ($role) {
            'system_admin' => [
                'tenants' => Route::has('admin.tenants.index')  ? route('admin.tenants.index')  : null,
                'users'   => Route::has('admin.users.index')    ? route('admin.users.index')    : null,
                'reports' => Route::has('admin.reports.index')  ? route('admin.reports.index')  : null,
                'program' => url('/'),  // fallback
                'materi'  => url('/'),
                'tugas'   => url('/'),
                'jadwal'  => url('/'),
            ],
            'admin', 'owner' => [
                'program' => Route::has('owner.programs.index') ? route('owner.programs.index') : null,
                'materi'  => Route::has('owner.programs.index') ? route('owner.programs.index') : null,
                'tugas'   => Route::has('owner.reports.index')  ? route('owner.reports.index')  : null,
                'reports' => Route::has('owner.reports.index')  ? route('owner.reports.index')  : null,
                'users'   => Route::has('owner.teachers.index') ? route('owner.teachers.index') : null,
                'tenants' => url('/'),
                'jadwal'  => url('/'),
            ],
            'teacher' => [
                'materi'  => Route::has('teacher.materials.index')   ? route('teacher.materials.index')   : null,
                'tugas'   => Route::has('teacher.assignments.index') ? route('teacher.assignments.index') : null,
                'jadwal'  => Route::has('teacher.schedules.index')   ? route('teacher.schedules.index')   : null,
                'program' => Route::has('teacher.programs.index')    ? route('teacher.programs.index')    : null,
                'users'   => Route::has('teacher.students.index')    ? route('teacher.students.index')    : null,
                'reports' => Route::has('teacher.reports.index')     ? route('teacher.reports.index')     : null,
            ],
            'student' => [
                'program' => Route::has('student.programs.index')    ? route('student.programs.index')    : null,
                'materi'  => Route::has('student.materials.index')   ? route('student.materials.index')   : null,
                'tugas'   => Route::has('student.assignments.index') ? route('student.assignments.index') : null,
                'jadwal'  => Route::has('student.schedules.index')   ? route('student.schedules.index')   : null,
                'users'   => Route::has('student.scores.index')      ? route('student.scores.index')      : null,
                'reports' => Route::has('student.progress.index')    ? route('student.progress.index')    : null,
            ],
            'parent' => [
                'program' => Route::has('parent.children.index')     ? route('parent.children.index')     : null,
                'materi'  => Route::has('parent.children.index')     ? route('parent.children.index')     : null,
                'tugas'   => Route::has('parent.children.index')     ? route('parent.children.index')     : null,
                'jadwal'  => Route::has('parent.children.index')     ? route('parent.children.index')     : null,
                'users'   => Route::has('parent.children.index')     ? route('parent.children.index')     : null,
                'reports' => Route::has('parent.children.index')     ? route('parent.children.index')     : null,
            ],
            default => [],
        };

        if (isset($map[$key]) && $map[$key]) {
            return redirect()->to($map[$key]);
        }

        // fallback: tampilkan halaman search sederhana
        return view('search.index', [
            'q'    => $q,
            'role' => $role,
        ]);
    }
}
