<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

use App\Models\User;
use App\Models\Classroom;

class ViewServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $user = Auth::user();
            if (!$user) {
                $view->with('showGlobalFilter', false);
                return;
            }

            // Tentukan role string
            $roleRaw = $user->role;
            if ($roleRaw instanceof \BackedEnum) $roleRaw = $roleRaw->value;
            elseif ($roleRaw instanceof \UnitEnum) $roleRaw = $roleRaw->name;
            $role = Str::lower((string) $roleRaw);

            // Tentukan route name
            $routeName = optional(Route::current())->getName() ?? '';

            // Tentukan di route mana filter global berlaku (bisa ditambah sesuai kebutuhan)
            $match = fn(array $prefixes) => collect($prefixes)->contains(fn($p) => Str::startsWith($routeName, $p));

            // Only admin & owner get the global multi-role filter bar.
            // Teacher, Student, Parent use contextual per-page filters instead.
            $enableFor =
                $match(['owner.']) ||
                $match(['admin.']);

            if (!$enableFor) {
                $view->with('showGlobalFilter', false);
                return;
            }

            // Siapkan dataset dasar sesuai role
            $filterBar = [
                'action' => url()->current(),
                'role'   => $role,
            ];

            // Admin/Owner/Teacher → Kelas & Siswa
            if (in_array($role, ['admin','owner','teacher'], true)) {
                // Kelas yang relevan:
                // - teacher: semua kelas yang dia ajar (via homeroom + program)
                // - owner/admin: semua kelas tenant
                $classroomsQuery = Classroom::query()
                    ->where('tenant_id', $user->tenant_id);

                if ($role === 'teacher') {
                    $classroomsQuery->where(function ($q) use ($user) {
                        // Homeroom teacher
                        $q->where('homeroom_teacher_id', $user->id);
                        // OR teaches via programs in this classroom
                        if (\App\Support\SchemaCache::hasColumn('programs', 'teacher_id')) {
                            $q->orWhereHas('programs', fn($p) =>
                                $p->where('teacher_id', $user->id)
                                  ->where('tenant_id', $user->tenant_id)
                            );
                        }
                        if (\App\Support\SchemaCache::hasColumn('programs', 'user_id')) {
                            $q->orWhereHas('programs', fn($p) =>
                                $p->where('user_id', $user->id)
                                  ->where('tenant_id', $user->tenant_id)
                            );
                        }
                    });
                }

                $classrooms = $classroomsQuery->orderBy('name')->get(['id','name','tenant_id']);
                $filterBar['classrooms'] = $classrooms;

                // Siswa pada kelas-kelas tersebut, sertakan classroom_ids untuk auto-filter client-side
                $students = User::query()
                    ->where('users.tenant_id', $user->tenant_id)
                    ->where('users.role', 'student')
                    ->when($classrooms->isNotEmpty(), fn($q) =>
                        $q->whereHas('classrooms', fn($w) => $w->whereIn('classrooms.id', $classrooms->pluck('id')))
                    )
                    ->with(['classrooms:id'])
                    ->orderBy('users.name')
                    ->get(['users.id','users.name'])
                    ->map(function ($s) {
                        $s->classroom_ids = $s->classrooms->pluck('id')->all();
                        unset($s->classrooms);
                        return $s;
                    })
                    ->values();

                $filterBar['students'] = $students;

                // Admin/Owner opsional: guru
                if (in_array($role, ['admin','owner'], true)) {
                    $teachers = User::query()
                        ->where('tenant_id', $user->tenant_id)
                        ->where('role','teacher')
                        ->with(['classrooms:id']) // agar bisa auto-filter oleh classroom
                        ->orderBy('name')
                        ->get(['id','name'])
                        ->map(function ($t) {
                            $t->classroom_ids = method_exists($t, 'classrooms') ? $t->classrooms->pluck('id')->all() : [];
                            unset($t->classrooms);
                            return $t;
                        })
                        ->values();

                    $filterBar['teachers'] = $teachers;
                    // tampilkan dropdown guru bagi admin/owner
                    $filterBar['showTeacher'] = true;
                }
            }

            // Student → daftar kelas dia sendiri, sembunyikan siswa/guru
            if ($role === 'student') {
                $classrooms = Classroom::query()
                    ->where('tenant_id', $user->tenant_id)
                    ->whereHas('users', fn($q) => $q->where('users.id', $user->id))
                    ->orderBy('name')
                    ->get(['id','name','tenant_id']);

                $filterBar['classrooms']  = $classrooms;
                $filterBar['showTeacher'] = false;
                $filterBar['showStudent'] = false;
            }

            // Parent → anak & kelas anak (opsional)
            if ($role === 'parent' && method_exists($user, 'children')) {
                $children = $user->children()
                    ->select('users.id','users.name')
                    ->with(['classrooms:id'])
                    ->orderBy('users.name')
                    ->get()
                    ->map(function ($c) {
                        $c->classroom_ids = method_exists($c, 'classrooms') ? $c->classrooms->pluck('id')->all() : [];
                        unset($c->classrooms);
                        return $c;
                    })
                    ->values();

                $filterBar['children']   = $children;
                $filterBar['showChild']  = true;

                // Kelas (gabungan semua kelas anak)
                $classroomIds = collect($children)->flatMap(fn($c) => $c->classroom_ids)->unique()->values();
                $classrooms = Classroom::query()
                    ->where('tenant_id', $user->tenant_id)
                    ->when($classroomIds->isNotEmpty(), fn($q) => $q->whereIn('id', $classroomIds))
                    ->orderBy('name')
                    ->get(['id','name','tenant_id']);

                $filterBar['classrooms'] = $classrooms;
                $filterBar['showTeacher'] = false;
                $filterBar['showStudent'] = false;
            }

            // Share ke semua view
            $view->with('showGlobalFilter', true);
            $view->with('filterBar', $filterBar);
        });
    }
}
