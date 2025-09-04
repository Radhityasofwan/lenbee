<?php

namespace App\Services;

use App\Models\{
    Mission,
    MissionCriteria,
    MissionReward,
    Program,
    UserMissionProgress,
    Attendance,
    AssignmentSubmission,
    Material,
    Schedule,
    User
};
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * MissionEvaluator
 * ---------------------------------------------------------
 * Dipanggil dari listeners event pembelajaran (submit/grade/attendance/read).
 * - Menemukan mission yang relevan bagi user
 * - Mengevaluasi seluruh kriteria
 * - Menandai completed & menerapkan reward (promosi level / points / badge / dll)
 */
class MissionEvaluator
{
    /**
     * Catatan kompatibilitas:
     * - Pemanggilan lama: evaluateForUser($user, $hintMissionIds)
     * - Pemanggilan baru: evaluateForUser($user, $contextArray[, $hintMissionIds])
     *   -> Metode ini akan otomatis mendeteksi apakah argumen kedua adalah "context" atau "hint id".
     */
    public function evaluateForUser(User $user, array $contextOrHint = [], ?array $hintMissionIds = null): void
    {
        // Deteksi otomatis: jika argumen kedua adalah daftar integer (hint), treat as hint.
        $looksLikeHint = !empty($contextOrHint)
            && array_values($contextOrHint) === $contextOrHint    // numeric keys
            && count(array_filter($contextOrHint, fn($v) => is_int($v) || ctype_digit((string)$v))) === count($contextOrHint);

        $context = $looksLikeHint ? [] : $contextOrHint;
        if ($looksLikeHint && $hintMissionIds === null) {
            $hintMissionIds = array_map('intval', $contextOrHint);
        }

        // Bangun query dari tabel missions secara eksplisit agar FROM selalu jelas (menghindari 1096 No tables used)
        $q = Mission::query()
            ->select('missions.*')
            ->where('missions.tenant_id', $user->tenant_id)
            ->where('missions.is_active', true);

        if (!empty($hintMissionIds)) {
            $q->whereIn('missions.id', array_values(array_unique(array_map('intval', $hintMissionIds))));
        }

        // Untuk student batasi visibilitas mission; non-student lihat semua mission di tenant
        if (method_exists($user, 'isStudent') ? $user->isStudent() : true) {
            $q->where(function (Builder $w) use ($user) {
                // GLOBAL
                $w->where('missions.scope_type', Mission::SCOPE_GLOBAL);

                // CLASSROOM: membership siswa
                if (Schema::hasTable('classroom_user')) {
                    $w->orWhere(function (Builder $w2) use ($user) {
                        $w2->where('missions.scope_type', Mission::SCOPE_CLASSROOM)
                           ->whereIn('missions.scope_id', function ($sub) use ($user) {
                               $sub->select('classroom_id')
                                   ->from('classroom_user')
                                   ->where('user_id', $user->id);
                               if (Schema::hasColumn('classroom_user', 'tenant_id')) {
                                   $sub->where('tenant_id', $user->tenant_id);
                               }
                           });
                    });
                }

                // PROGRAM: program milik tenant & visible untuk siswa
                $w->orWhere(function (Builder $w3) use ($user) {
                    $w3->where('missions.scope_type', Mission::SCOPE_PROGRAM)
                       ->whereExists(function ($sub) use ($user) {
                           $progTbl = (new Program)->getTable();
                           $sub->selectRaw('1')
                               ->from($progTbl)
                               ->whereColumn("$progTbl.id", 'missions.scope_id')
                               ->where("$progTbl.tenant_id", $user->tenant_id)
                               ->where(function ($qq) use ($progTbl, $user) {
                                   // program umum (classroom_id NULL)
                                   $qq->whereNull("$progTbl.classroom_id");

                                   // atau program pada classroom membership siswa
                                   if (Schema::hasTable('classroom_user')) {
                                       $qq->orWhereIn("$progTbl.classroom_id", function ($cu) use ($user) {
                                           $cu->select('classroom_id')
                                              ->from('classroom_user')
                                              ->where('user_id', $user->id);
                                           if (Schema::hasColumn('classroom_user', 'tenant_id')) {
                                               $cu->where('tenant_id', $user->tenant_id);
                                           }
                                       });
                                   }
                               });
                       });
                });
            });
        }

        $missions = $q->with(['criteria', 'rewards'])->get();

        foreach ($missions as $mission) {
            $this->evaluateSingle($user, $mission, $context);
        }
    }

    public function onAssignmentSubmitted(AssignmentSubmission $submission): void
    {
        $user = $submission->student; // relasi student -> User (diasumsikan)
        if (!$user instanceof User) return;

        $missionIds = $this->missionIdsHintFor('completion', ['assignment_ids' => [$submission->assignment_id]], $user);
        $this->evaluateForUser($user, [], $missionIds);
    }

    public function onAssignmentGraded(AssignmentSubmission $submission): void
    {
        $user = $submission->student;
        if (!$user instanceof User) return;

        $missionIds = array_merge(
            $this->missionIdsHintFor('completion', ['assignment_ids' => [$submission->assignment_id]], $user),
            $this->missionIdsHintFor('score', ['assignment_ids' => [$submission->assignment_id]], $user)
        );
        $this->evaluateForUser($user, [], array_values(array_unique($missionIds)));
    }

    public function onAttendanceRecorded(Attendance $attendance): void
    {
        $user = $attendance->student; // relasi ke User
        if (!$user instanceof User) return;

        $schedule  = $attendance->schedule;
        $programId = $schedule?->program_id;

        $missionIds = $this->missionIdsHintFor('attendance', ['program_ids' => array_filter([(int) $programId])], $user);
        $this->evaluateForUser($user, [], $missionIds);
    }

    public function onMaterialRead(User $user, int $materialId): void
    {
        $missionIds = $this->missionIdsHintFor('completion', ['material_ids' => [$materialId]], $user);
        $this->evaluateForUser($user, [], $missionIds);
    }

    // ---------------------------------------------------------------------
    // Core evaluator
    // ---------------------------------------------------------------------

    protected function evaluateSingle(User $user, Mission $mission, array $context = []): void
    {
        // Pastikan progress terbuat
        $progress = $mission->startOrGetProgress($user);
        if (method_exists($progress, 'ensureInProgress')) {
            $progress->ensureInProgress();
        }

        // Jika sudah completed, skip
        if (property_exists($progress, 'is_completed') ? $progress->is_completed : ($progress->status ?? null) === UserMissionProgress::STATUS_COMPLETED) {
            return;
        }

        // Semua criteria harus terpenuhi
        foreach ($mission->compiledCriteria() as $crit) {
            if (!$this->checkCriterion($user, $mission, $crit['type'], (array) $crit['config'])) {
                return; // ada satu yang gagal → mission belum complete
            }
        }

        // Tandai selesai + beri reward
        DB::transaction(function () use ($user, $mission, $progress) {
            if (method_exists($progress, 'markCompleted')) {
                $progress->markCompleted();
            } else {
                $progress->update([
                    'status'       => UserMissionProgress::STATUS_COMPLETED,
                    'completed_at' => now(),
                ]);
            }
            $this->applyRewards($user, $mission);
        });
    }

    protected function checkCriterion(User $user, Mission $mission, string $type, array $cfg): bool
    {
        return match ($type) {
            'completion' => $this->criterionCompletion($user, $cfg),
            'score'      => $this->criterionScore($user, $cfg),
            'attendance' => $this->criterionAttendance($user, $cfg),
            'time'       => $this->criterionTime($user, $cfg),
            'sequence'   => $this->criterionSequence($user, $cfg),
            'custom'     => $this->criterionCustom($user, $mission, $cfg),
            default      => false,
        };
    }

    /**
     * completion:
     * - target: assignments/materials/programs
     *   cfg: {
     *     target: "assignment"|"material"|"program",
     *     assignment_ids?: int[],
     *     material_ids?: int[],
     *     program_ids?: int[],
     *     min?: int (default: jumlah target)
     *   }
     */
    protected function criterionCompletion(User $user, array $cfg): bool
    {
        $target = strtolower($cfg['target'] ?? 'assignment');
        $min    = (int) ($cfg['min'] ?? 0);

        if ($target === 'assignment') {
            $ids = array_values(array_unique(array_map('intval', (array) ($cfg['assignment_ids'] ?? []))));
            if (empty($ids)) return false;

            $q = DB::table('assignment_submissions')
                ->where('student_id', $user->id)
                ->whereIn('assignment_id', $ids);

            if (Schema::hasColumn('assignment_submissions', 'status')) {
                $q->whereIn('status', ['submitted','graded','completed','done']);
            } else {
                $q->whereNotNull('submitted_at');
            }

            $done = (int) $q->distinct('assignment_id')->count('assignment_id');
            $min  = $min > 0 ? $min : count($ids);
            return $done >= $min;
        }

        if ($target === 'material') {
            $ids = array_values(array_unique(array_map('intval', (array) ($cfg['material_ids'] ?? []))));
            if (empty($ids)) return false;

            if (Schema::hasTable('material_reads')) {
                $q = DB::table('material_reads')
                    ->where('user_id', $user->id)
                    ->whereIn('material_id', $ids);

                if (Schema::hasColumn('material_reads', 'completed_at')) {
                    $q->whereNotNull('completed_at');
                }

                $done = (int) $q->distinct('material_id')->count('material_id');
            } else {
                $q = DB::table('activity_logs')
                    ->where('action', 'material.read')
                    ->where('user_id', $user->id)
                    ->whereIn('subject_id', $ids);
                $done = (int) $q->distinct('subject_id')->count('subject_id');
            }

            $min = $min > 0 ? $min : count($ids);
            return $done >= $min;
        }

        if ($target === 'program') {
            $ids = array_values(array_unique(array_map('intval', (array) ($cfg['program_ids'] ?? []))));
            if (empty($ids)) return false;

            $q = DB::table('assignments')->whereIn('program_id', $ids);
            $totalAssignments = (int) $q->count();

            if ($totalAssignments === 0) return false;

            $haveSubs = DB::table('assignment_submissions')
                ->where('student_id', $user->id)
                ->whereIn('assignment_id', function ($sub) use ($ids) {
                    $sub->from('assignments')->select('id')->whereIn('program_id', $ids);
                });

            if (Schema::hasColumn('assignment_submissions', 'status')) {
                $haveSubs->whereIn('status', ['submitted','graded','completed','done']);
            } else {
                $haveSubs->whereNotNull('submitted_at');
            }

            $distinctDone = (int) $haveSubs->distinct('assignment_id')->count('assignment_id');

            $min = $min > 0 ? $min : $totalAssignments;
            return $distinctDone >= $min;
        }

        return false;
    }

    /**
     * score:
     *  cfg: {
     *    min_score: float (0..100),
     *    assignment_ids?: int[],
     *    program_ids?: int[], // avg submission score pada assignments program tsb
     *    any?: bool (default false) → true jika salah satu memenuhi
     *  }
     */
    protected function criterionScore(User $user, array $cfg): bool
    {
        $min   = isset($cfg['min_score']) ? (float) $cfg['min_score'] : 0.0;
        $any   = (bool) ($cfg['any'] ?? false);

        $ok = false;
        $checks = 0;

        // by assignment_ids
        $aids = array_values(array_unique(array_map('intval', (array) ($cfg['assignment_ids'] ?? []))));
        if (!empty($aids)) {
            $checks++;
            $avg = (float) DB::table('assignment_submissions')
                ->where('student_id', $user->id)
                ->whereIn('assignment_id', $aids)
                ->avg('score');

            $ok = $any ? ($avg >= $min || $ok) : ($avg >= $min && !$ok ? true : $ok);
        }

        // by program_ids
        $pids = array_values(array_unique(array_map('intval', (array) ($cfg['program_ids'] ?? []))));
        if (!empty($pids)) {
            $checks++;
            $avg = (float) DB::table('assignment_submissions')
                ->where('student_id', $user->id)
                ->whereIn('assignment_id', function ($sub) use ($pids) {
                    $sub->from('assignments')->select('id')->whereIn('program_id', $pids);
                })
                ->avg('score');

            $ok = $any ? ($avg >= $min || $ok) : ($avg >= $min && !$ok ? true : $ok);
        }

        return $checks > 0 ? $ok : false;
    }

    /**
     * attendance:
     *  cfg: {
     *    program_ids?: int[],
     *    min_sessions: int (default 1),
     *    status?: ["present","attended","booked"] (default: present|attended)
     *  }
     */
    protected function criterionAttendance(User $user, array $cfg): bool
    {
        $pids        = array_values(array_unique(array_map('intval', (array) ($cfg['program_ids'] ?? []))));
        $minSessions = max(1, (int) ($cfg['min_sessions'] ?? 1));

        $status = (array) ($cfg['status'] ?? ['present', 'attended']);
        if (empty($status)) $status = ['present', 'attended'];

        $q = DB::table('attendances')->where('student_id', $user->id);

        if (!empty($pids)) {
            $q->whereIn('schedule_id', function ($sub) use ($pids) {
                $sub->from('schedules')->select('id')->whereIn('program_id', $pids);
            });
        }

        if (Schema::hasColumn('attendances', 'status')) {
            $q->whereIn('status', $status);
        }

        $count = (int) $q->count();
        return $count >= $minSessions;
    }

    /**
     * time:
     *  cfg: {
     *    before?: "YYYY-mm-dd HH:ii:ss",   // semua event (grade/submit/read/attend) terakhir <= before
     *    days?: int                         // minimal 1; artinya selesai dalam N hari sejak progress dimulai (naif)
     *  }
     * Catatan: implementasi ringan; boleh dikembangkan sesuai kebutuhan.
     */
    protected function criterionTime(User $user, array $cfg): bool
    {
        // Soft-pass bila tidak ada constraint
        if (empty($cfg['before']) && empty($cfg['days'])) {
            return true;
        }

        // Jika 'before' diisi → cek aktivitas terakhir (submission/attendance/material) <= before
        if (!empty($cfg['before'])) {
            $deadline = strtotime((string) $cfg['before']);
            if ($deadline === false) return true; // tidak valid → anggap lolos

            $last = $this->lastActivityTs($user);
            return $last !== null ? $last <= $deadline : false;
        }

        // Jika 'days' diisi → asumsikan progress harus completed; pengecekan dilakukan ketika completed
        return true;
    }

    /**
     * sequence:
     *  cfg: {
     *    require_order: ["material:ID", "assignment:ID", ...]
     *  }
     * Implementasi ringan: cek minimal semua item selesai; validasi urutan dapat ditambahkan.
     */
    protected function criterionSequence(User $user, array $cfg): bool
    {
        $req = (array) ($cfg['require_order'] ?? []);
        if (empty($req)) return true;

        $allOk = true;
        foreach ($req as $token) {
            if (str_starts_with($token, 'material:')) {
                $id = (int) substr($token, 9);
                $ok = $this->criterionCompletion($user, [
                    'target' => 'material',
                    'material_ids' => [$id],
                    'min' => 1,
                ]);
            } elseif (str_starts_with($token, 'assignment:')) {
                $id = (int) substr($token, 11);
                $ok = $this->criterionCompletion($user, [
                    'target' => 'assignment',
                    'assignment_ids' => [$id],
                    'min' => 1,
                ]);
            } else {
                $ok = false;
            }
            if (!$ok) { $allOk = false; break; }
        }

        return $allOk;
    }

    /**
     * custom:
     *  cfg: { key: "...", value: "...", ... }
     * Diserahkan ke hook/extension. Default: false.
     */
    protected function criterionCustom(User $user, Mission $mission, array $cfg): bool
    {
        // Bisa dihubungkan ke pipeline/contract terpisah untuk rule khusus
        return false;
    }

    // ---------------------------------------------------------------------
    // Rewards
    // ---------------------------------------------------------------------

    protected function applyRewards(User $user, Mission $mission): void
    {
        foreach ($mission->rewards as $reward) {
            $this->applySingleReward($user, $mission, $reward);
        }

        // Jika mission punya promotion_level → dorong promosi level
        if (!empty($mission->promotion_level)) {
            $this->promoteUserByMissionScope($user, $mission, $mission->promotion_level);
        }
    }

    protected function applySingleReward(User $user, Mission $mission, MissionReward $reward): void
    {
        $cfg = (array) ($reward->config_json ?? []);
        switch ($reward->type) {
            case 'points':
                if (Schema::hasTable('activity_logs')) {
                    DB::table('activity_logs')->insert([
                        'tenant_id'  => $user->tenant_id,
                        'user_id'    => $user->id,
                        'action'     => 'reward.points',
                        'subject_id' => $mission->id,
                        'meta_json'  => json_encode(['points' => (int) ($cfg['points'] ?? 0)]),
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
                break;

            case 'badge':
                if (Schema::hasTable('activity_logs')) {
                    DB::table('activity_logs')->insert([
                        'tenant_id'  => $user->tenant_id,
                        'user_id'    => $user->id,
                        'action'     => 'reward.badge',
                        'subject_id' => $mission->id,
                        'meta_json'  => json_encode(['badge_code' => (string) ($cfg['badge_code'] ?? 'BADGE')]),
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
                break;

            case 'certificate':
                if (Schema::hasTable('activity_logs')) {
                    DB::table('activity_logs')->insert([
                        'tenant_id'  => $user->tenant_id,
                        'user_id'    => $user->id,
                        'action'     => 'reward.certificate',
                        'subject_id' => $mission->id,
                        'meta_json'  => json_encode(['template_id' => (int) ($cfg['certificate_template_id'] ?? 0)]),
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
                break;

            case 'unlock_level':
                $targetLevel = (string) ($cfg['unlock_level'] ?? $mission->promotion_level ?? '');
                if ($targetLevel !== '') {
                    $this->promoteUserByMissionScope($user, $mission, $targetLevel);
                }
                break;
        }
    }

    protected function promoteUserByMissionScope(User $user, Mission $mission, string $targetLevel): void
    {
        // Tentukan classroom target berdasarkan scope
        $classroomId = null;

        if ($mission->scope_type === Mission::SCOPE_CLASSROOM) {
            $classroomId = (int) $mission->scope_id;
        } elseif ($mission->scope_type === Mission::SCOPE_PROGRAM) {
            $program = Program::query()->select('id','classroom_id')->find((int) $mission->scope_id);
            $classroomId = $program?->classroom_id ?: null;
        } else {
            $classroomId = null; // GLOBAL → biarkan LevelGate memilih kelas aktif bila ada
        }

        \App\Support\LevelGate::promoteTo($user, $targetLevel, $classroomId);
    }

    // ---------------------------------------------------------------------
    // Utils
    // ---------------------------------------------------------------------

    /**
     * Beri hint id misi yang mungkin relevan untuk event tertentu agar query lebih hemat.
     * type: 'completion'|'score'|'attendance'|'time'|'sequence'|'custom' (opsional, tidak dipakai saat ini)
     */
    protected function missionIdsHintFor(string $type, array $cfg, User $user, ?int $scopeId = null): array
    {
        $q = Mission::query()
            ->select('missions.id')
            ->where('missions.tenant_id', $user->tenant_id)
            ->where('missions.is_active', true)
            ->where(function (Builder $qb) use ($scopeId) {
                // GLOBAL selalu ikut
                $qb->where('missions.scope_type', Mission::SCOPE_GLOBAL);

                // scope_id spesifik (mis. program) jika diberikan
                if (!empty($scopeId)) {
                    $qb->orWhere('missions.scope_id', (int) $scopeId);
                }
            });

        // Filter JSON OR-ANY untuk masing-masing daftar ID
        $maps = [
            'assignment_ids' => 'config_json->assignment_ids',
            'material_ids'   => 'config_json->material_ids',
            'program_ids'    => 'config_json->program_ids',
        ];

        foreach ($maps as $cfgKey => $jsonPath) {
            if (!empty($cfg[$cfgKey])) {
                $vals = array_values(array_unique(array_map('intval', (array) $cfg[$cfgKey])));
                $this->whereJsonContainsAny($q, $jsonPath, $vals);
            }
        }

        return $q->pluck('id')->all();
    }

    /** Tambahkan klausa (JSON_CONTAINS col ANY OF $vals) secara aman. */
    protected function whereJsonContainsAny(Builder $q, string $column, array $vals): void
    {
        if (empty($vals)) return;

        $q->where(function (Builder $sub) use ($column, $vals) {
            foreach ($vals as $v) {
                $sub->orWhereJsonContains($column, $v);
            }
        });
    }

    protected function lastActivityTs(User $user): ?int
    {
        $candidates = [];

        if (Schema::hasTable('assignment_submissions')) {
            $col = Schema::hasColumn('assignment_submissions','graded_at') ? 'graded_at' : 'updated_at';
            $ts  = DB::table('assignment_submissions')
                ->where('student_id', $user->id)
                ->max($col);
            if ($ts) $candidates[] = strtotime($ts);
        }

        if (Schema::hasTable('material_reads')) {
            $col = Schema::hasColumn('material_reads','completed_at') ? 'completed_at' : 'updated_at';
            $ts  = DB::table('material_reads')->where('user_id', $user->id)->max($col);
            if ($ts) $candidates[] = strtotime($ts);
        }

        if (Schema::hasTable('attendances')) {
            $col = Schema::hasColumn('attendances','updated_at') ? 'updated_at' : null;
            if ($col) {
                $ts = DB::table('attendances')->where('student_id', $user->id)->max($col);
                if ($ts) $candidates[] = strtotime($ts);
            }
        }

        if (empty($candidates)) return null;
        return max($candidates);
    }
}
