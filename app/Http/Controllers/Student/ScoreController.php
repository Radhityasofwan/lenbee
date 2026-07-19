<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Assignment, AssignmentSubmission, Program};
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;

class ScoreController extends Controller
{
    /**
     * GET /student/scores
     * Nilai saya dari assignments pada program yang visible.
     * Filter: q (judul assignment), program_id, classroom_id.
     */
    public function index(Request $request)
    {
        $student     = $request->user();
        $q           = trim((string) $request->query('q', ''));
        $programId   = (int) $request->query('program_id', 0);
        $classroomId = (int) $request->query('classroom_id', 0);

        $assignmentsQ = Assignment::query()
            ->whereHas('program', function ($p) use ($student, $programId, $classroomId) {
                $p->visibleTo($student)
                  ->when($programId > 0, fn ($qq) => $qq->where('id', $programId))
                  ->when(
                      $classroomId > 0,
                      fn ($qq) => \App\Support\SchemaCache::hasColumn('programs', 'classroom_id')
                          ? $qq->where('classroom_id', $classroomId)
                          : $qq->whereHas('classroom', fn ($c) => $c->where('classrooms.id', $classroomId))
                  );
            })
            ->when($q !== '', fn ($qr) => $qr->where('title', 'like', "%{$q}%"));

        $this->applyAudienceFilter($assignmentsQ, $student);

        $assignmentIds = $assignmentsQ->pluck('assignments.id');

        $scores = new LengthAwarePaginator([], 0, 15, $request->integer('page', 1), [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);

        $avgScore = 0.0;
        $passRate = 0.0;

        if ($assignmentIds->isNotEmpty()) {
            $base = DB::table('assignment_submissions as s')
                ->join('assignments as a', 'a.id', '=', 's.assignment_id')
                ->join('programs as p', 'p.id', '=', 'a.program_id')
                ->when(\App\Support\SchemaCache::hasColumn('assignment_submissions', 'tenant_id'),
                    fn ($qr) => $qr->where('s.tenant_id', $student->tenant_id))
                ->where('s.student_id', $student->id)
                ->whereIn('s.assignment_id', $assignmentIds)
                ->whereNotNull('s.grade')
                ->when($q !== '', fn ($qr) => $qr->where('a.title', 'like', "%{$q}%"));

            $avgScore = (float) ((clone $base)->avg('s.grade') ?? 0);
            $totalCount = (int) (clone $base)->count();
            $passCount = (int) (clone $base)->where('s.grade', '>=', 60)->count();
            $passRate = $totalCount > 0 ? round(($passCount / $totalCount) * 100, 2) : 0;

            $rows = (clone $base)
                ->select([
                    's.grade',
                    's.feedback',
                    's.graded_at',
                    's.updated_at',
                    's.created_at',
                    'a.title as assignment_title',
                    'p.title as program_title',
                ])
                ->orderByDesc('s.graded_at')
                ->orderByDesc('s.updated_at')
                ->paginate(15)
                ->withQueryString();

            $scores = $rows->through(function ($row) {
                $createdAt = $row->graded_at ?? $row->updated_at ?? $row->created_at;
                return (object) [
                    'score' => (float) $row->grade,
                    'notes' => $row->feedback,
                    'created_at' => $createdAt ? Carbon::parse($createdAt) : null,
                    'assignment' => (object) ['title' => $row->assignment_title],
                    'program' => (object) ['title' => $row->program_title],
                ];
            });
        }

        $programOptions = Program::query()
            ->visibleTo($student)
            ->orderBy('title')
            ->pluck('title', 'id');

        return view('student.scores.index', [
            'scores'         => $scores,
            'programOptions' => $programOptions,
            'filters'        => [
                'q'            => $q,
                'program_id'   => $programId,
                'classroom_id' => $classroomId,
            ],
            'avgScore'       => $avgScore,
            'passRate'       => $passRate,
        ]);
    }

    /* =========================== Helpers =========================== */

    private function hasColumn(string $table, string $column): bool
    {
        try { return \App\Support\SchemaCache::hasColumn($table, $column); } catch (\Throwable) { return false; }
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
