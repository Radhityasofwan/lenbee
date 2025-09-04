<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{ Program, Assignment, AssignmentSubmission };
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProgressController extends Controller
{
    /**
     * GET /student/progress
     * Ringkasan & detail progres siswa — TERKUNCI oleh classroom + level.
     */
    public function index(Request $request)
    {
        $student  = $request->user();
        $tenantId = (int) $student->tenant_id;
        $userId   = (int) $student->id;

        // =========================================================
        // 1) Program yang benar-benar terlihat oleh siswa ini
        // =========================================================
        $visibleProgramIds = $this->visibleProgramIds($student); // Collection<int>
        $allowedLevelsMap  = $this->allowedLevelsPerProgram($student, $visibleProgramIds); // [program_id => [allowedLevels]]

        // =========================================================
        // 2) Summary
        // =========================================================
        $programsEnrolled = $visibleProgramIds->count();

        // Total assignments: distinct submissions milik siswa untuk assignment pada program visible
        [$assignmentsTotal, $assignmentsCompleted, $avgScore] =
            $this->submissionStats($userId, $tenantId, $visibleProgramIds);

        $progressPercent = $assignmentsTotal > 0
            ? round(($assignmentsCompleted / $assignmentsTotal) * 100, 1)
            : 0.0;

        $materialsRead = $this->countMaterialsRead($userId, $tenantId, $visibleProgramIds);
        $lastActivity  = $this->lastActivityAt($userId, $tenantId, $visibleProgramIds);

        // =========================================================
        // 3) Details
        // =========================================================
        $recentScores = $this->recentScores($userId, $tenantId, $visibleProgramIds, 10);
        $upcoming     = $this->upcomingDeadlines($tenantId, $visibleProgramIds, $allowedLevelsMap, 7);

        $data = [
            'summary' => [
                'programs_enrolled'     => $programsEnrolled,
                'assignments_total'     => $assignmentsTotal,
                'assignments_completed' => $assignmentsCompleted,
                'progress_percent'      => $progressPercent,
                'avg_score'             => $avgScore,
                'materials_read'        => $materialsRead,
                'last_activity'         => $lastActivity?->toDateTimeString(),
            ],
            'recent_scores' => $recentScores,
            'upcoming'      => $upcoming,
        ];

        return view('student.progress.index', $data);
    }

    /* =========================================================================
     |                                HELPERS
     * ========================================================================= */

    private function hasTable(string $table): bool
    {
        try { return Schema::hasTable($table); } catch (\Throwable) { return false; }
    }

    private function hasCol(string $table, string $col): bool
    {
        try { return Schema::hasColumn($table, $col); } catch (\Throwable) { return false; }
    }

    /**
     * Program IDs yang terlihat oleh siswa sesuai Policy (tenant + classroom + level Program).
     * Menggunakan Eloquent scope Program::visibleTo($user) bila tersedia.
     */
    private function visibleProgramIds($student): Collection
    {
        try {
            return Program::query()
                ->visibleTo($student)
                ->pluck('id');
        } catch (\Throwable) {
            // Fallback keras (seharusnya jarang dipakai)
            return collect();
        }
    }

    /**
     * Hitung statistik dari submissions milik user untuk assignments pada program visible.
     * Return: [totalDistinct, completedDistinct, avgScore]
     */
        private function submissionStats(int $userId, int $tenantId, Collection $visibleProgramIds): array
    {
        if (!$this->hasTable('assignment_submissions')) {
            return [0, 0, 0.0];
        }

        $sub = DB::table('assignment_submissions as s')
            ->join('assignments as a', 'a.id', '=', 's.assignment_id')
            ->when($this->hasCol('s', 'tenant_id'), fn($q) => $q->where('s.tenant_id', $tenantId))
            // ✅ gunakan student_id, bukan user_id
            ->where('s.student_id', $userId)
            ->whereIn('a.program_id', $visibleProgramIds);

        $totalDistinct = (int) (clone $sub)->distinct('s.assignment_id')->count('s.assignment_id');

        $completed = (clone $sub)
            ->when($this->hasCol('s', 'status'), fn($q) => $q->where('s.status', 'completed'))
            ->distinct('s.assignment_id')
            ->count('s.assignment_id');

        $avgScore = (float) (clone $sub)->avg('s.grade');

        return [$totalDistinct, $completed, $avgScore];
    }

    /**
     * Hitung jumlah materials yang sudah dibaca/selesai, dibatasi ke program visible jika memungkinkan.
     */
    private function countMaterialsRead(int $userId, int $tenantId, Collection $visibleProgramIds): int
    {
        // 1) material_reads (paling akurat)
        if ($this->hasTable('material_reads')) {
            $q = DB::table('material_reads as mr')
                ->when($this->hasCol('mr','tenant_id'), fn($qr) => $qr->where('mr.tenant_id', $tenantId))
                ->where('mr.user_id', $userId);

            // batasi ke program visible jika struktur memungkinkan (join ke materials)
            if ($this->hasTable('materials') && $this->hasCol('materials','program_id')) {
                $q->join('materials as m', 'm.id', '=', 'mr.material_id')
                  ->whereIn('m.program_id', $visibleProgramIds);
            }

            if ($this->hasCol('mr','completed_at')) {
                $q->whereNotNull('mr.completed_at');
            }

            $materialKey = $this->hasCol('mr','material_id') ? 'mr.material_id' : 'mr.id';
            return (int) $q->distinct($materialKey)->count($materialKey);
        }

        // 2) fallback: activity_logs (aksi material.read)
        if ($this->hasTable('activity_logs')) {
            $q = DB::table('activity_logs as l')
                ->where('l.action', 'material.read')
                ->when($this->hasCol('l','tenant_id'), fn($qr) => $qr->where('l.tenant_id', $tenantId))
                ->where('l.user_id', $userId);

            return (int) $q->count();
        }

        return 0;
    }

    /**
     * Ambil timestamp aktivitas terakhir dari submissions/material_reads/activity_logs
     * — dibatasi program visible bila memungkinkan.
     */
    private function lastActivityAt(int $userId, int $tenantId, Collection $visibleProgramIds): ?Carbon
    {
        $candidates = [];

        // submissions
        if ($this->hasTable('assignment_submissions')) {
            $q = DB::table('assignment_submissions as s')
                ->join('assignments as a', 'a.id', '=', 's.assignment_id')
                ->where('s.user_id', $userId)
                ->when($this->hasCol('s','tenant_id'), fn($qr) => $qr->where('s.tenant_id', $tenantId))
                ->whereIn('a.program_id', $visibleProgramIds);
            $col = $this->hasCol('s','updated_at') ? 's.updated_at' : null;
            if ($col && ($ts = $q->max($col))) $candidates[] = Carbon::parse($ts);
        }

        // material_reads
        if ($this->hasTable('material_reads')) {
            $q = DB::table('material_reads as mr')
                ->where('mr.user_id', $userId)
                ->when($this->hasCol('mr','tenant_id'), fn($qr) => $qr->where('mr.tenant_id', $tenantId));

            if ($this->hasTable('materials') && $this->hasCol('materials','program_id')) {
                $q->join('materials as m', 'm.id', '=', 'mr.material_id')
                  ->whereIn('m.program_id', $visibleProgramIds);
            }

            $col = $this->hasCol('mr','updated_at')
                ? 'mr.updated_at'
                : ($this->hasCol('mr','completed_at') ? 'mr.completed_at' : null);

            if ($col && ($ts = $q->max($col))) $candidates[] = Carbon::parse($ts);
        }

        // activity_logs (tidak dibatasi program)
        if ($this->hasTable('activity_logs')) {
            $q = DB::table('activity_logs as l')
                ->where('l.user_id', $userId)
                ->when($this->hasCol('l','tenant_id'), fn($qr) => $qr->where('l.tenant_id', $tenantId));
            if ($this->hasCol('l','created_at')) {
                if ($ts = $q->max('l.created_at')) $candidates[] = Carbon::parse($ts);
            }
        }

        if (empty($candidates)) return null;
        return collect($candidates)->sortDesc()->first();
    }

    /**
     * Skor terbaru (dari submissions) dibatasi program visible.
     * Return: array of ['assignment_id','score','graded_at']
     */
    private function recentScores(int $userId, int $tenantId, Collection $visibleProgramIds, int $limit = 10): array
    {
        if (!$this->hasTable('assignment_submissions') || !$this->hasCol('assignment_submissions','score')) {
            return [];
        }

        $orderCol = $this->hasCol('assignment_submissions','graded_at') ? 's.graded_at' : 's.updated_at';

        return DB::table('assignment_submissions as s')
            ->join('assignments as a', 'a.id', '=', 's.assignment_id')
            ->select([
                's.assignment_id',
                's.score',
                DB::raw($this->hasCol('assignment_submissions','graded_at')
                    ? 's.graded_at'
                    : 's.updated_at as graded_at'),
            ])
            ->where('s.user_id', $userId)
            ->when($this->hasCol('s','tenant_id'), fn($qr) => $qr->where('s.tenant_id', $tenantId))
            ->whereIn('a.program_id', $visibleProgramIds)
            ->orderByDesc($orderCol)
            ->limit($limit)
            ->get()
            ->map(function ($row) {
                return [
                    'assignment_id' => (int) $row->assignment_id,
                    'score'         => (float) $row->score,
                    'graded_at'     => $row->graded_at ? Carbon::parse($row->graded_at)->toDateTimeString() : null,
                ];
            })
            ->toArray();
    }

    /**
     * Deadlines 7 hari ke depan untuk assignments pada program visible
     * + disaring sesuai allowed level per program (assignment.level override program.level).
     * Return: array of ['assignment_id','title','deadline']
     */
    private function upcomingDeadlines(int $tenantId, Collection $visibleProgramIds, array $allowedLevelsMap, int $daysAhead = 7): array
    {
        if (!$this->hasTable('assignments')) return [];

        $now = Carbon::now();
        $max = $now->copy()->addDays($daysAhead);

        // tentukan kolom deadline
        $deadlineCol = $this->hasCol('assignments','due_date') ? 'due_date'
            : ($this->hasCol('assignments','deadline_at') ? 'deadline_at' : null);
        if (!$deadlineCol) return [];

        // query dasar
        $q = DB::table('assignments')
            ->select([
                'id as assignment_id',
                DB::raw($this->hasCol('assignments','title') ? 'title' : "CONCAT('Assignment #', id) as title"),
                DB::raw("$deadlineCol as deadline_at"),
                'program_id',
                $this->hasCol('assignments','level') ? 'level' : DB::raw('NULL as level'),
            ])
            ->whereNotNull($deadlineCol)
            ->whereBetween($deadlineCol, [$now, $max])
            ->whereIn('program_id', $visibleProgramIds);

        if ($this->hasCol('assignments','tenant_id')) {
            $q->where('tenant_id', $tenantId);
        }

        // Ambil lalu saring berdasarkan allowed level per program
        $rows = $q->orderBy($deadlineCol)->limit(100)->get();

        return collect($rows)->filter(function ($r) use ($allowedLevelsMap) {
                $pid = (int) $r->program_id;
                $allowed = $allowedLevelsMap[$pid] ?? ['basic','intermediate','advance'];
                $effectiveLevel = $r->level ? strtolower($r->level) : null; // jika null → bebas
                return is_null($effectiveLevel) || in_array($effectiveLevel, $allowed, true);
            })
            ->map(function ($r) {
                return [
                    'assignment_id' => (int) $r->assignment_id,
                    'title'         => $r->title,
                    'deadline'      => $r->deadline_at ? Carbon::parse($r->deadline_at)->toDateTimeString() : null,
                ];
            })
            ->values()
            ->toArray();
    }

    /**
     * Bangun peta allowed levels per-program untuk siswa:
     * - Jika program.level ada → hanya level tsb
     * - Jika program.level null & ada classroom_id → ambil pivot classroom_user.level siswa
     * - Jika tidak ada keduanya → bebas (basic|intermediate|advance)
     *
     * @return array<int, string[]> [program_id => [allowedLevels]]
     */
    private function allowedLevelsPerProgram($student, Collection $programIds): array
    {
        if ($programIds->isEmpty()) return [];

        // Ambil (id, classroom_id, level) dari tabel programs (hemat query)
        $programRows = Program::query()
            ->whereIn('id', $programIds)
            ->get(['id','classroom_id','level']);

        // Ambil level pivot untuk semua classroom_id unik
        $pivotLevels = [];
        $classroomIds = $programRows->pluck('classroom_id')->filter()->unique()->values();
        if ($classroomIds->isNotEmpty() && $this->hasTable('classroom_user')) {
            $qr = DB::table('classroom_user')
                ->whereIn('classroom_id', $classroomIds)
                ->where('user_id', $student->id);

            if ($this->hasCol('classroom_user','tenant_id')) {
                $qr->where('tenant_id', $student->tenant_id);
            }

            if ($this->hasCol('classroom_user','level')) {
                $pivotLevels = $qr->pluck('level','classroom_id')->map(fn($v) => $v ? strtolower($v) : null)->all();
            }
        }

        $map = [];
        foreach ($programRows as $p) {
            $pid  = (int) $p->id;
            $plev = $p->level ? strtolower($p->level) : null;

            if ($plev) {
                $map[$pid] = [ $plev ];
                continue;
            }

            $cId = (int) ($p->classroom_id ?? 0);
            $piv = $cId ? ($pivotLevels[$cId] ?? null) : null;

            if ($piv) {
                $map[$pid] = [ $piv ];
            } else {
                $map[$pid] = ['basic','intermediate','advance'];
            }
        }

        return $map;
    }
}
