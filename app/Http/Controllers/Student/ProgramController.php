<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    /**
     * GET /student/programs
     * Daftar program yang terlihat untuk siswa, terkunci oleh classroom & level.
     * Filter: q, classroom_id (opsional). Hanya program aktif bila kolom tersedia.
     */
    public function index(Request $request)
    {
        $student = $request->user();

        $q           = trim((string) $request->query('q', ''));
        $classroomId = (int) $request->query('classroom_id', 0);

        $programs = Program::query()
            ->visibleTo($student)
            ->when(
                $classroomId > 0,
                fn ($qr) => \App\Support\SchemaCache::hasColumn('programs', 'classroom_id')
                    ? $qr->where('classroom_id', $classroomId)
                    : $qr->whereHas('classroom', fn ($c) => $c->where('classrooms.id', $classroomId))
            )
            ->when($q !== '', fn ($qr) => $qr->where('title', 'like', "%{$q}%"))
            ->when($this->hasColumn('programs', 'is_active'), fn ($qr) => $qr->where('is_active', true))
            ->with([
                'classroom:id,name,homeroom_teacher_id',
                'user:id,name',
            ])
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        // Level siswa per classroom
        $levelsByClassroom = $this->levelsByClassroom($student->id, $student->tenant_id);

        // Mark each program as locked/unlocked
        $programs->getCollection()->transform(function ($p) use ($student) {
            $p->is_locked = !$p->isUnlockedFor($student);
            return $p;
        });

        // Classrooms for filter dropdown
        $classrooms = \App\Models\Classroom::query()
            ->where('tenant_id', $student->tenant_id)
            ->whereHas('users', fn($q) => $q->where('users.id', $student->id))
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('student.programs.index', [
            'programs'          => $programs,
            'q'                 => $q,
            'classroomId'       => $classroomId,
            'levelsByClassroom' => $levelsByClassroom,
            'classrooms'        => $classrooms,
        ]);
    }

    /**
     * GET /student/programs/{program}
     * Detail program + daftar materi & tugas (terkunci level).
     */
    public function show(Request $request, int $programId)
    {
        $student = $request->user();

        $program = Program::query()
            ->visibleTo($student)
            ->with(['classroom:id,name', 'user:id,name'])
            ->findOrFail($programId);

        // Tentukan level yang diizinkan untuk siswa pada program ini
        [$allowedLevels, $pivotLevel, $programLevel] = $this->resolveAllowedLevels($student->id, $student->tenant_id, $program);

        // page sizes
        $materialsPerPage   = (int) $request->query('materials_size', 10);
        $assignmentsPerPage = (int) $request->query('assignments_size', 10);

        // Materials (ikut program & filter level)
        $materials = $program->materials()
            ->ordered('asc')
            ->where(function ($q) use ($allowedLevels) {
                $q->whereNull('level');
                if (!empty($allowedLevels)) {
                    $q->orWhereIn('level', $allowedLevels);
                }
            })
            ->paginate($materialsPerPage, ['*'], 'materials_page')
            ->withQueryString();

        // Assignments (ikut program & filter level)
        $assignments = $program->assignments()
            ->when($this->hasColumn('assignments', 'due_date'),
                fn($q) => $q->orderBy('due_date', 'asc')->orderBy('id', 'asc'),
                fn($q) => $q->orderBy('id', 'asc'))
            ->where(function ($q) use ($allowedLevels) {
                $q->whereNull('level');
                if (!empty($allowedLevels)) {
                    $q->orWhereIn('level', $allowedLevels);
                }
            })
            ->tap(fn ($q) => $this->applyAudienceFilter($q, $student))
            ->paginate($assignmentsPerPage, ['*'], 'assignments_page')
            ->withQueryString();

        return view('student.programs.show', [
            'program'      => $program,
            'materials'    => $materials,
            'assignments'  => $assignments,
            'pivotLevel'   => $pivotLevel,
            'programLevel' => $programLevel,
            'allowed'      => $allowedLevels,
        ]);
    }

    /* =========================== Helpers =========================== */

    private function hasColumn(string $table, string $column): bool
    {
        try { return \App\Support\SchemaCache::hasColumn($table, $column); } catch (\Throwable) { return false; }
    }

    /** level siswa per classroom (pivot) -> [classroom_id => level|null] */
    private function levelsByClassroom(int $userId, int $tenantId): array
    {
        if (!\App\Support\SchemaCache::hasTable('classroom_user')) return [];

        $q = \DB::table('classroom_user')->where('user_id', $userId);
        if ($this->hasColumn('classroom_user', 'tenant_id')) {
            $q->where('tenant_id', $tenantId);
        }

        if ($this->hasColumn('classroom_user', 'level')) {
            return $q->pluck('level', 'classroom_id')
                ->map(fn ($v) => $v ? strtolower($v) : null)
                ->all();
        }

        $ids = $q->pluck('classroom_id')->all();
        return array_fill_keys(array_map('intval', $ids), null);
    }

    /**
     * Tentukan allowedLevels untuk siswa pada suatu program.
     */
    private function resolveAllowedLevels(int $userId, int $tenantId, Program $program): array
    {
        $programLevel = $program->level ? strtolower($program->level) : null;

        if ($programLevel) {
            return [[ $programLevel ], null, $programLevel];
        }

        $pivotLevel = null;
        if ($program->classroom_id) {
            $levels = $this->levelsByClassroom($userId, $tenantId);
            $pivotLevel = $levels[$program->classroom_id] ?? null;
        }

        if ($pivotLevel) {
            return [[ strtolower($pivotLevel) ], $pivotLevel, null];
        }

        return [[ 'basic', 'intermediate', 'advance' ], null, null];
    }

    /**
     * Filter assignments berdasarkan audiens (auto/manual) agar konsisten dengan policy.
     */
    private function applyAudienceFilter(Builder $q, $student): void
    {
        $asgTable = $q->getModel()->getTable();
        $studentId = (int) $student->id;

        if ($this->hasColumn($asgTable, 'tenant_id') && !empty($student->tenant_id)) {
            $q->where($asgTable . '.tenant_id', $student->tenant_id);
        }

        $hasAssignScope = $this->hasColumn($asgTable, 'assign_scope');
        $hasPivot = \App\Support\SchemaCache::hasTable('assignment_user')
            && $this->hasColumn('assignment_user', 'assignment_id')
            && $this->hasColumn('assignment_user', 'user_id');

        $hasProgramClassroom = \App\Support\SchemaCache::hasTable('programs')
            && $this->hasColumn('programs', 'classroom_id')
            && \App\Support\SchemaCache::hasTable('classroom_user')
            && $this->hasColumn('classroom_user', 'classroom_id')
            && $this->hasColumn('classroom_user', 'user_id');

        $hasClassroomLevel = $this->hasColumn('classroom_user', 'level');
        $hasAsgLevel = $this->hasColumn($asgTable, 'level');
        $hasProgramLevel = $this->hasColumn('programs', 'level');

        $effectiveLevelExpr = null;
        if ($hasAsgLevel && $hasProgramLevel) {
            $effectiveLevelExpr = "COALESCE({$asgTable}.level, programs.level)";
        } elseif ($hasAsgLevel) {
            $effectiveLevelExpr = "{$asgTable}.level";
        } elseif ($hasProgramLevel) {
            $effectiveLevelExpr = "programs.level";
        }

        if ($hasAssignScope) {
            $q->where(function ($w) use (
                $asgTable,
                $studentId,
                $hasPivot,
                $hasProgramClassroom,
                $hasClassroomLevel,
                $effectiveLevelExpr
            ) {
                if ($hasPivot) {
                    $w->where(function ($m) use ($asgTable, $studentId) {
                        $m->where($asgTable . '.assign_scope', 'manual')
                          ->whereExists(function ($x) use ($asgTable, $studentId) {
                              $x->select(DB::raw(1))
                                ->from('assignment_user')
                                ->whereColumn('assignment_user.assignment_id', $asgTable . '.id')
                                ->where('assignment_user.user_id', $studentId);
                          });
                    });
                }

                $w->orWhere(function ($a) use (
                    $asgTable,
                    $studentId,
                    $hasProgramClassroom,
                    $hasClassroomLevel,
                    $effectiveLevelExpr
                ) {
                    $a->where(function ($s) use ($asgTable) {
                        $s->where($asgTable . '.assign_scope', 'auto')
                          ->orWhereNull($asgTable . '.assign_scope');
                    });

                    if (!$hasProgramClassroom) {
                        $a->whereRaw('1=0');
                        return;
                    }

                    $a->whereExists(function ($x) use (
                        $asgTable,
                        $studentId,
                        $hasClassroomLevel,
                        $effectiveLevelExpr
                    ) {
                        $x->select(DB::raw(1))
                          ->from('programs')
                          ->join('classroom_user', 'classroom_user.classroom_id', '=', 'programs.classroom_id')
                          ->whereColumn('programs.id', $asgTable . '.program_id')
                          ->where('classroom_user.user_id', $studentId);

                        if ($effectiveLevelExpr && $hasClassroomLevel) {
                            $x->where(function ($qq) use ($effectiveLevelExpr) {
                                $qq->whereNull('classroom_user.level')
                                   ->orWhereRaw('LOWER(classroom_user.level) = LOWER(' . $effectiveLevelExpr . ')');
                            });
                        }
                    });
                });
            });
        } elseif ($hasPivot) {
            $q->whereExists(function ($x) use ($asgTable, $studentId) {
                $x->select(DB::raw(1))
                  ->from('assignment_user')
                  ->whereColumn('assignment_user.assignment_id', $asgTable . '.id')
                  ->where('assignment_user.user_id', $studentId);
            });
        }
    }
}
