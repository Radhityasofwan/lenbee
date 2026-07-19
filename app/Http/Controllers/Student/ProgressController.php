<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Assignment, AssignmentSubmission, Program};
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProgressController extends Controller
{
    /**
     * GET /student/progress
     * Ringkasan progres sederhana — hanya program yang visible ke siswa.
     */
    public function index(Request $request)
    {
        $student   = $request->user();
        $tenantId  = (int) $student->tenant_id;
        $studentId = (int) $student->id;

        $programsEnrolled = (int) Program::query()->visibleTo($student)->count();

        $assignmentsQ = Assignment::query()
            ->whereHas('program', fn ($p) => $p->visibleTo($student));
        $this->applyAudienceFilter($assignmentsQ, $student);

        $assignmentsTotal = (int) (clone $assignmentsQ)->count();
        $assignmentIds = $assignmentsTotal > 0
            ? (clone $assignmentsQ)->pluck('assignments.id')
            : collect();

        $assignmentsCompleted = 0;
        $avgScore = 0.0;
        $progressPercent = 0.0;
        $recentScores = [];
        $upcoming = [];

        if ($assignmentIds->isNotEmpty()) {
            $subBase = AssignmentSubmission::query()
                ->where('student_id', $studentId)
                ->whereIn('assignment_id', $assignmentIds)
                ->when(
                    $this->hasColumn('assignment_submissions', 'tenant_id'),
                    fn ($q) => $q->where('tenant_id', $tenantId)
                );

            $assignmentsCompleted = (int) (clone $subBase)
                ->when(
                    $this->hasColumn('assignment_submissions', 'status'),
                    fn ($q) => $q->whereIn('status', ['submitted', 'completed', 'graded'])
                )
                ->distinct('assignment_id')
                ->count('assignment_id');

            $avgScore = (float) ((clone $subBase)->whereNotNull('grade')->avg('grade') ?? 0);

            $progressPercent = $assignmentsTotal > 0
                ? round(($assignmentsCompleted / $assignmentsTotal) * 100, 1)
                : 0.0;

            $recentScores = (clone $subBase)
                ->whereNotNull('grade')
                ->with('assignment:id,title')
                ->orderByDesc('graded_at')
                ->orderByDesc('updated_at')
                ->take(10)
                ->get(['assignment_id', 'grade', 'graded_at', 'updated_at'])
                ->map(function ($row) {
                    $gradedAt = $row->graded_at ?? $row->updated_at;
                    return [
                        'assignment_id' => $row->assignment_id,
                        'title' => $row->assignment?->title,
                        'score' => (float) $row->grade,
                        'graded_at' => $gradedAt ? Carbon::parse($gradedAt)->toDateTimeString() : null,
                    ];
                })
                ->all();

            if ($this->hasColumn('assignments', 'due_date')) {
                $start = now();
                $end = now()->addDays(7);
                $upcoming = (clone $assignmentsQ)
                    ->whereBetween('due_date', [$start, $end])
                    ->orderBy('due_date', 'asc')
                    ->take(10)
                    ->get(['id', 'title', 'due_date'])
                    ->map(function ($a) {
                        return [
                            'assignment_id' => $a->id,
                            'title' => $a->title,
                            'deadline' => optional($a->due_date)->format('d M Y, H:i'),
                        ];
                    })
                    ->all();
            }
        }

        // Materials read (opsional)
        $materialsRead = 0;
        if (\App\Support\SchemaCache::hasTable('material_reads')) {
            $mr = DB::table('material_reads')->where('user_id', $studentId);
            if ($this->hasColumn('material_reads', 'tenant_id')) $mr->where('tenant_id', $tenantId);
            $materialsRead = (int) $mr->count();
        }

        // Last activity (terbaru pada assignment visible)
        $lastActivity = null;
        if ($assignmentIds->isNotEmpty() && $this->hasColumn('assignment_submissions', 'updated_at')) {
            $ts = AssignmentSubmission::query()
                ->where('student_id', $studentId)
                ->whereIn('assignment_id', $assignmentIds)
                ->max('updated_at');
            $lastActivity = $ts ? Carbon::parse($ts)->toDateTimeString() : null;
        }

        return view('student.progress.index', [
            'programsEnrolled'     => $programsEnrolled,
            'assignmentsTotal'     => $assignmentsTotal,
            'assignmentsCompleted' => $assignmentsCompleted,
            'progressPercent'      => $progressPercent,
            'avgScore'             => $avgScore,
            'materialsRead'        => $materialsRead,
            'lastActivity'         => $lastActivity,
            'recentScores'         => $recentScores,
            'upcoming'             => $upcoming,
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
