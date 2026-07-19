<?php

namespace App\Services;

use App\Models\{Assignment, AssignmentSubmission, Program, User, ActivityLog};
use Illuminate\Support\Facades\DB;

class ProgramCompletionService
{
    /**
     * Cek apakah semua assignment program untuk student sudah selesai,
     * lalu dispatch event ProgramCompleted jika perlu.
     */
    public function checkAndDispatch(User $student, Program $program): void
    {
        if (!method_exists($student, 'isStudent') || !$student->isStudent()) return;

        $assignmentIds = $this->visibleAssignmentIdsForStudent($student, $program);
        if (empty($assignmentIds)) return;

        $doneIds = $this->completedAssignmentIds($student, $assignmentIds);
        if (count($doneIds) < count($assignmentIds)) return;

        if ($this->alreadyLogged($student, $program->id)) return;

        event(new \App\Events\ProgramCompleted($student, $program));
    }

    /**
     * Ambil progres completion assignment pada program.
     * @return array{done:int,total:int,percent:int,completed:bool}
     */
    public function assignmentProgress(User $student, Program $program): array
    {
        $assignmentIds = $this->visibleAssignmentIdsForStudent($student, $program);
        $total = count($assignmentIds);
        if ($total === 0) {
            return ['done' => 0, 'total' => 0, 'percent' => 0, 'completed' => false];
        }

        $doneIds = $this->completedAssignmentIds($student, $assignmentIds);
        $done = count($doneIds);
        $percent = min(100, (int) round(($done / $total) * 100));

        return [
            'done' => $done,
            'total' => $total,
            'percent' => $percent,
            'completed' => $done >= $total,
        ];
    }

    /**
     * Assignment IDs yang relevan untuk student (respect assign_scope & level sederhana).
     * @return int[]
     */
    public function visibleAssignmentIdsForStudent(User $student, Program $program): array
    {
        $q = Assignment::query()->where('program_id', $program->id);

        $hasAssignScope = \App\Support\SchemaCache::hasColumn('assignments', 'assign_scope');
        $hasPivot = \App\Support\SchemaCache::hasTable('assignment_user')
            && \App\Support\SchemaCache::hasColumn('assignment_user', 'assignment_id')
            && \App\Support\SchemaCache::hasColumn('assignment_user', 'user_id');

        if ($hasAssignScope && $hasPivot) {
            $studentId = (int) $student->id;
            $q->where(function ($w) use ($studentId) {
                $w->where('assign_scope', 'auto')
                  ->orWhere(function ($m) use ($studentId) {
                      $m->where('assign_scope', 'manual')
                        ->whereIn('assignments.id', function ($sub) use ($studentId) {
                            $sub->from('assignment_user')
                                ->select('assignment_id')
                                ->where('user_id', $studentId);
                        });
                  });
            });
        }

        // Level sederhana: jika program punya level & student punya level berbeda → tidak relevan
        $studentLevel = $this->studentLevelForProgram($student, $program);
        if ($studentLevel && $program->level && strtolower((string) $program->level) !== strtolower($studentLevel)) {
            return [];
        }

        if ($studentLevel && \App\Support\SchemaCache::hasColumn('assignments', 'level')) {
            $q->where(function ($w) use ($studentLevel) {
                $w->whereNull('assignments.level')
                  ->orWhereRaw('LOWER(assignments.level) = ?', [strtolower($studentLevel)]);
            });
        }

        return $q->pluck('assignments.id')->map(fn ($v) => (int) $v)->all();
    }

    /**
     * @param int[] $assignmentIds
     * @return int[]
     */
    public function completedAssignmentIds(User $student, array $assignmentIds): array
    {
        if (empty($assignmentIds)) return [];

        $q = AssignmentSubmission::query()
            ->where('student_id', $student->id)
            ->whereIn('assignment_id', $assignmentIds);

        if (\App\Support\SchemaCache::hasColumn('assignment_submissions', 'status')) {
            $q->whereIn('status', ['submitted', 'graded', 'completed', 'done']);
        } else {
            $q->whereNotNull('submitted_at');
        }

        return $q->distinct('assignment_id')->pluck('assignment_id')->map(fn ($v) => (int) $v)->all();
    }

    private function studentLevelForProgram(User $student, Program $program): ?string
    {
        if (!$program->classroom_id) return null;
        if (!\App\Support\SchemaCache::hasTable('classroom_user')) return null;
        if (!\App\Support\SchemaCache::hasColumn('classroom_user', 'level')) return null;

        $q = DB::table('classroom_user')
            ->where('user_id', $student->id)
            ->where('classroom_id', $program->classroom_id);

        if (\App\Support\SchemaCache::hasColumn('classroom_user', 'tenant_id')) {
            $q->where('tenant_id', $student->tenant_id);
        }

        $lvl = $q->value('level');
        return $lvl ? strtolower((string) $lvl) : null;
    }

    private function alreadyLogged(User $student, int $programId): bool
    {
        if (!\App\Support\SchemaCache::hasTable('activity_logs')) return false;
        if (!\App\Support\SchemaCache::hasColumn('activity_logs', 'details')) return false;

        return ActivityLog::query()
            ->where('user_id', $student->id)
            ->where('action', 'program_completed')
            ->where('details->program_id', $programId)
            ->exists();
    }
}
