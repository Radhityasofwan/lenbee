<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

trait UsesGlobalToolbarFilters
{
    /**
     * Ambil filter dari Global Toolbar: classroom_id, student_id, q.
     */
    protected function filters(Request $request, $user): array
    {
        return [
            'tenant_id'    => $user->tenant_id ?? null,
            'classroom_id' => ($cid = (int) $request->get('classroom_id', 0)) > 0 ? $cid : null,
            'student_id'   => ($sid = (int) $request->get('student_id', 0))  > 0 ? $sid : null,
            'q'            => trim((string) $request->get('q', '')),
        ];
    }

    /** Helper: cek kolom ada di tabel builder. */
    protected function hasColumn(Builder $q, string $column): bool
    {
        $table = $q->getModel()->getTable();
        return \App\Support\SchemaCache::hasColumn($table, $column);
    }

    /** Helper: cek relasi ada di model. */
    protected function hasRelation(Builder $q, string $relation): bool
    {
        $model = $q->getModel();
        return \method_exists($model, $relation);
    }

    /** Helper: whereLike aman untuk 'q'. */
    protected function whereLike(Builder $q, string $term): Builder
    {
        if ($term === '') return $q;

        $table = $q->getModel()->getTable();

        return $q->where(function (Builder $w) use ($table, $term) {
            if (\App\Support\SchemaCache::hasColumn($table, 'title')) {
                $w->where('title', 'like', "%{$term}%");
            } elseif (\App\Support\SchemaCache::hasColumn($table, 'name')) {
                $w->where('name', 'like', "%{$term}%");
            }
        });
    }

    /* =========================================================
     * PROGRAMS
     * =======================================================*/
    protected function applyToPrograms(Builder $q, array $f): Builder
    {
        if ($f['classroom_id']) {
            if ($this->hasColumn($q, 'classroom_id')) {
                $q->where('classroom_id', $f['classroom_id']);
            } else {
                // fallback via relasi
                $q->whereHas('classroom', fn (Builder $c) =>
                    $c->where('classrooms.id', $f['classroom_id']));
            }
        }

        if ($f['student_id']) {
            // tampilkan program dengan kelas yang diikuti siswa tsb
            $q->whereHas('classroom.users', fn (Builder $u) =>
                $u->where('users.id', $f['student_id']));
        }

        return $this->whereLike($q, $f['q']);
    }

    /* =========================================================
     * MATERIALS
     * =======================================================*/
    protected function applyToMaterials(Builder $q, array $f): Builder
    {
        // filter kelas lewat program
        if ($f['classroom_id']) {
            $q->whereHas('program', function (Builder $p) use ($f) {
                if (\App\Support\SchemaCache::hasColumn($p->getModel()->getTable(), 'classroom_id')) {
                    $p->where('classroom_id', $f['classroom_id']);
                } else {
                    $p->whereHas('classroom', fn (Builder $c) =>
                        $c->where('classrooms.id', $f['classroom_id']));
                }
            });
        }

        // filter siswa: prefer relasi khusus jika ada, kalau tidak fallback ke membership kelas
        if ($f['student_id']) {
            if ($this->hasRelation($q, 'reads')) {
                $q->whereHas('reads', fn (Builder $r) =>
                    $r->where('user_id', $f['student_id']));
            } elseif ($this->hasRelation($q, 'readLogs')) {
                $q->whereHas('readLogs', fn (Builder $r) =>
                    $r->where('user_id', $f['student_id']));
            } else {
                $q->whereHas('program.classroom.users', fn (Builder $u) =>
                    $u->where('users.id', $f['student_id']));
            }
        }

        return $this->whereLike($q, $f['q']);
    }

    /* =========================================================
     * ASSIGNMENTS
     * =======================================================*/
    protected function applyToAssignments(Builder $q, array $f): Builder
    {
        if ($f['classroom_id']) {
            $q->whereHas('program', function (Builder $p) use ($f) {
                if (\App\Support\SchemaCache::hasColumn($p->getModel()->getTable(), 'classroom_id')) {
                    $p->where('classroom_id', $f['classroom_id']);
                } else {
                    $p->whereHas('classroom', fn (Builder $c) =>
                        $c->where('classrooms.id', $f['classroom_id']));
                }
            });
        }

        if ($f['student_id']) {
            if ($this->hasRelation($q, 'submissions')) {
                $q->whereHas('submissions', fn (Builder $s) =>
                    $s->where('student_id', $f['student_id']));
            } else {
                $q->whereHas('program.classroom.users', fn (Builder $u) =>
                    $u->where('users.id', $f['student_id']));
            }
        }

        return $this->whereLike($q, $f['q']);
    }

    /* =========================================================
     * SCHEDULES
     * =======================================================*/
    protected function applyToSchedules(Builder $q, array $f): Builder
    {
        if ($f['classroom_id']) {
            $q->whereHas('program', function (Builder $p) use ($f) {
                if (\App\Support\SchemaCache::hasColumn($p->getModel()->getTable(), 'classroom_id')) {
                    $p->where('classroom_id', $f['classroom_id']);
                } else {
                    $p->whereHas('classroom', fn (Builder $c) =>
                        $c->where('classrooms.id', $f['classroom_id']));
                }
            });
        }

        if ($f['student_id']) {
            // 1) direct column student_id
            if ($this->hasColumn($q, 'student_id')) {
                $q->where('student_id', $f['student_id']);
            }
            // 2) relasi attendances
            elseif ($this->hasRelation($q, 'attendances')) {
                $q->whereHas('attendances', fn (Builder $a) =>
                    $a->where('student_id', $f['student_id']));
            }
            // 3) fallback membership kelas melalui program
            else {
                $q->whereHas('program.classroom.users', fn (Builder $u) =>
                    $u->where('users.id', $f['student_id']));
            }
        }

        return $this->whereLike($q, $f['q']);
    }

    /* =========================================================
     * STUDENTS (untuk halaman Teacher>Students)
     * =======================================================*/
    protected function applyToStudents(Builder $q, array $f): Builder
    {
        // Pastikan ini benar-benar siswa pada tenant
        if ($f['tenant_id']) $q->where('tenant_id', $f['tenant_id']);
        $q->where('role', 'student');

        if ($f['student_id']) {
            $q->where('id', $f['student_id']);
        }

        if ($f['classroom_id']) {
            // perlu relasi classrooms di User
            $q->whereHas('classrooms', fn (Builder $c) =>
                $c->where('classrooms.id', $f['classroom_id']));
        }

        // cari di name/email kalau ada
        if ($f['q'] !== '') {
            $table = $q->getModel()->getTable();
            $q->where(function (Builder $w) use ($table, $f) {
                if (\App\Support\SchemaCache::hasColumn($table, 'name')) {
                    $w->where('name', 'like', "%{$f['q']}%");
                }
                if (\App\Support\SchemaCache::hasColumn($table, 'email')) {
                    $w->orWhere('email', 'like', "%{$f['q']}%");
                }
            });
        }

        return $q;
    }
}
