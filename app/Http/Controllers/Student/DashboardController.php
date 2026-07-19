<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{ Assignment, AssignmentSubmission, Schedule, Program, Material, ActivityLog, AiFeedback, Mission };
use App\Services\MissionProgressService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $student   = Auth::user();
        $tenantId  = $student->tenant_id;
        $studentId = (int) $student->id;

        // ── LEVEL DATA ──
        $studentLevel = 'basic'; // default
        if (\App\Support\SchemaCache::hasTable('classroom_user') && \App\Support\SchemaCache::hasColumn('classroom_user', 'level')) {
            $levels = DB::table('classroom_user')
                ->where('user_id', $studentId)
                ->whereNotNull('level')
                ->where('level', '!=', '')
                ->pluck('level')
                ->unique()
                ->values()
                ->all();
            if (!empty($levels)) {
                // Prioritaskan level tertinggi
                $levelOrder = ['basic' => 0, 'intermediate' => 1, 'advance' => 2];
                usort($levels, fn($a, $b) => ($levelOrder[$b] ?? 0) <=> ($levelOrder[$a] ?? 0));
                $studentLevel = $levels[0];
            }
        }

        // Programs (hanya yang visible untuk siswa)
        $programQuery = Program::query()->visibleTo($student);
        if ($this->hasColumn('programs', 'is_active')) {
            $programQuery->where('is_active', true);
        }
        $totalPrograms = (int) $programQuery->count();

        // Programs by level
        $byLevel = ['basic' => 0, 'intermediate' => 0, 'advance' => 0];
        $levelOrder = ['basic' => 0, 'intermediate' => 1, 'advance' => 2];
        foreach ((clone $programQuery)->get(['level']) as $p) {
            $lvl = strtolower($p->level ?? '');
            if (isset($byLevel[$lvl])) $byLevel[$lvl]++;
        }
        $studentLevelIndex = $levelOrder[$studentLevel] ?? 0;
        $unlockedCount = 0;
        foreach ($byLevel as $lvl => $cnt) {
            if (($levelOrder[$lvl] ?? 0) <= $studentLevelIndex) $unlockedCount += $cnt;
        }
        $lockedCount = $totalPrograms - $unlockedCount;

        // Pending assignments (visible + belum lewat due date + belum submit)
        $pendingQ = Assignment::query()
            ->whereHas('program', fn ($p) => $p->visibleTo($student));
        $this->applyAudienceFilter($pendingQ, $student);
        if ($this->hasColumn('assignments', 'due_date')) {
            $pendingQ->whereDate('due_date', '>=', now())->orderBy('due_date');
        } else {
            $pendingQ->latest('id');
        }
        $pendingQ->whereDoesntHave('submissions', function ($q) use ($studentId) {
            $q->where('student_id', $studentId)
              ->whereIn('status', ['submitted', 'completed', 'graded']);
        });
        $pendingAssignments = $pendingQ->take(6)->get();

        // Upcoming schedules — hanya yang visible untuk siswa
        $startCol = $this->scheduleStartColumn();
        $upcomingSchedules = Schedule::query()
            ->whereHas('program', fn ($p) => $p->visibleTo($student))
            ->when(
                $this->hasColumn('schedules', 'student_id'),
                fn ($qr) => $qr->where(fn ($w) => $w->whereNull('student_id')->orWhere('student_id', $studentId))
            )
            ->when($this->hasColumn('schedules', 'tenant_id'), fn ($qr) => $qr->where('tenant_id', $tenantId))
            ->where($startCol, '>=', now())
            ->with('program:id,title')
            ->orderBy($startCol, 'asc')
            ->take(5)
            ->get();

        // Recent materials (program visible)
        $recentMaterials = Material::query()
            ->whereHas('program', fn ($p) => $p->visibleTo($student))
            ->when($this->hasColumn('materials','tenant_id'), fn($q)=>$q->where('tenant_id',$tenantId))
            ->latest('id')
            ->take(5)
            ->get();

        // Recent scores (sumber: assignment_submissions, sinkron dengan progress/scores)
        $recentScores = collect();
        $visibleAssignmentsQ = Assignment::query()
            ->whereHas('program', fn ($p) => $p->visibleTo($student));
        $this->applyAudienceFilter($visibleAssignmentsQ, $student);
        $visibleAssignmentIds = (clone $visibleAssignmentsQ)->pluck('assignments.id');

        if ($visibleAssignmentIds->isNotEmpty()) {
            $rows = DB::table('assignment_submissions as s')
                ->join('assignments as a', 'a.id', '=', 's.assignment_id')
                ->when(
                    $this->hasColumn('assignment_submissions', 'tenant_id'),
                    fn ($q) => $q->where('s.tenant_id', $tenantId)
                )
                ->where('s.student_id', $studentId)
                ->whereIn('s.assignment_id', $visibleAssignmentIds)
                ->whereNotNull('s.grade')
                ->orderByDesc('s.graded_at')
                ->orderByDesc('s.updated_at')
                ->take(5)
                ->get([
                    's.grade',
                    's.graded_at',
                    's.updated_at',
                    's.created_at',
                    'a.title as assignment_title',
                ]);

            $recentScores = $rows->map(function ($row) {
                $createdAt = $row->graded_at ?? $row->updated_at ?? $row->created_at;
                return (object) [
                    'score' => (float) $row->grade,
                    'created_at' => $createdAt ? Carbon::parse($createdAt) : null,
                    'assignment' => (object) ['title' => $row->assignment_title],
                ];
            });
        }

        // Progress (hanya assignment visible)
        $totalActiveAssignmentsQ = Assignment::query()
            ->whereHas('program', fn ($p) => $p->visibleTo($student));
        $this->applyAudienceFilter($totalActiveAssignmentsQ, $student);
        if ($this->hasColumn('assignments', 'due_date')) {
            $totalActiveAssignmentsQ->whereDate('due_date', '>=', now());
        }
        $totalActiveAssignments = (int) $totalActiveAssignmentsQ->count();

        $mySubmitted = AssignmentSubmission::query()
            ->when($this->hasColumn('assignment_submissions','tenant_id'), fn($q)=>$q->where('tenant_id',$tenantId))
            ->where('student_id',$studentId)
            ->whereIn('status', ['submitted','completed','graded'])
            ->whereHas('assignment', function ($q) use ($student) {
                $q->whereHas('program', fn ($p) => $p->visibleTo($student));
                $this->applyAudienceFilter($q, $student);
                if ($this->hasColumn('assignments', 'due_date')) {
                    $q->whereDate('due_date', '>=', now());
                }
            })
            ->count();

        // Assignment progress
        $assignmentProgress = $totalActiveAssignments > 0
            ? round(($mySubmitted / $totalActiveAssignments) * 100) : 0;

        // Mission query — filter by scope AND student level
        $missionLevels = ['basic'];
        if ($studentLevel === 'intermediate' || $studentLevel === 'advance') $missionLevels = ['basic','intermediate'];
        if ($studentLevel === 'advance') $missionLevels = ['basic','intermediate','advance'];

        $activeMissions = Mission::where('tenant_id', $tenantId)
            ->where('is_active', true)
            ->where(function ($q) use ($student, $missionLevels) {
                $q->where('scope_type', Mission::SCOPE_GLOBAL)
                  ->orWhere(function ($sq) use ($student) {
                      $sq->where('scope_type', Mission::SCOPE_CLASSROOM)
                         ->whereIn('scope_id', function ($cq) use ($student) {
                             $cq->select('classroom_id')->from('classroom_user')->where('user_id', $student->id);
                         });
                  })
                  ->orWhere(function ($sq) use ($student) {
                      $sq->where('scope_type', Mission::SCOPE_PROGRAM)
                         ->whereIn('scope_id', function ($pq) use ($student) {
                             $pq->select('program_id')->from('program_user')->where('user_id', $student->id);
                         });
                  });
            })
            ->where(function ($q) use ($missionLevels) {
                $q->whereNull('promotion_level')->orWhereIn('promotion_level', $missionLevels);
            })
            ->with(['criteria', 'rewards', 'classroom:id,name', 'program:id,title,classroom_id'])
            ->get();

        // Mission progress & combined score
        $missionProgress = [];
        $missionPct = 0;
        if ($activeMissions->isNotEmpty()) {
            $progressService = app(MissionProgressService::class);
            $totalMissionPct = 0;
            foreach ($activeMissions as $m) {
                $mp = $progressService->buildForMission($student, $m);
                $missionProgress[$m->id] = $mp;
                $totalMissionPct += (int)($mp['progress_percent'] ?? 0);
            }
            $missionPct = (int) round($totalMissionPct / $activeMissions->count());
        }

        // Combined: average of assignment + mission progress
        $hasAssignments = $totalActiveAssignments > 0;
        $hasMissions = $activeMissions->isNotEmpty();
        $divider = ($hasAssignments ? 1 : 0) + ($hasMissions ? 1 : 0);
        $progressPercent = $divider > 0
            ? (int) round(($assignmentProgress + $missionPct) / $divider) : 0;

        // Group missions by classroom
        $missionsByClassroom = [];
        foreach ($activeMissions as $m) {
            $key = 'global';
            if ($m->scope_type === Mission::SCOPE_CLASSROOM && $m->classroom) {
                $key = $m->classroom->name;
            } elseif ($m->scope_type === Mission::SCOPE_PROGRAM && $m->program?->classroom_id) {
                $cls = \App\Models\Classroom::find($m->program->classroom_id);
                $key = $cls ? $cls->name : 'Program';
            }
            if (!isset($missionsByClassroom[$key])) $missionsByClassroom[$key] = [];
            $missionsByClassroom[$key][] = $m;
        }

        $missionLevelUp = null;
        if (\App\Support\SchemaCache::hasTable('activity_logs')) {
            $missionLevelUp = ActivityLog::query()
                ->where('user_id', $studentId)
                ->where('action', 'mission_level_up')
                ->latest('id')
                ->first();
        }

        // AI Feedback dari guru
        $aiFeedbacks = AiFeedback::where('student_id', $studentId)
            ->whereNull('dismissed_at')
            ->where('created_at', '>=', now()->subDays(3))
            ->with('assignment:id,title')
            ->latest()
            ->get();

        return view('student.dashboard', compact(
            'totalPrograms',
            'pendingAssignments',
            'upcomingSchedules',
            'recentMaterials',
            'recentScores',
            'progressPercent',
            'missionLevelUp',
            'studentLevel',
            'byLevel',
            'unlockedCount',
            'lockedCount',
            'studentLevelIndex',
            'aiFeedbacks',
            'activeMissions',
            'missionsByClassroom',
            'missionProgress'
        ));
    }

    /* =========================== Helpers =========================== */

    private function hasColumn(string $table, string $column): bool
    {
        try { return \App\Support\SchemaCache::hasColumn($table, $column); } catch (\Throwable) { return false; }
    }

    private function scheduleStartColumn(): string
    {
        if ($this->hasColumn('schedules', 'scheduled_at')) return 'scheduled_at';
        if ($this->hasColumn('schedules', 'start_time')) return 'start_time';
        return 'start_at';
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
