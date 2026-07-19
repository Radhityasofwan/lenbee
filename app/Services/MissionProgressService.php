<?php

namespace App\Services;

use App\Models\{Mission, MissionCriteria, User, Assignment, Material, Program};
use Illuminate\Support\Facades\DB;

class MissionProgressService
{
    /** @var array<int, array{id:int,title:string}> */
    private array $assignmentCache = [];
    /** @var array<int, array{id:int,title:string}> */
    private array $materialCache = [];
    /** @var array<int, array{id:int,title:string,level?:string|null,classroom_id?:int|null}> */
    private array $programCache = [];

    public function __construct(private ?ProgramCompletionService $programCompletion = null)
    {
        $this->programCompletion ??= new ProgramCompletionService();
    }

    /**
     * @param \Illuminate\Support\Collection<int, Mission> $missions
     * @return array<int, array>
     */
    public function buildForMissions(User $user, $missions): array
    {
        $out = [];
        foreach ($missions as $m) {
            $out[$m->id] = $this->buildForMission($user, $m);
        }
        return $out;
    }

    public function buildForMission(User $user, Mission $mission): array
    {
        $criteria = [];
        $doneCount = 0;
        $total = $mission->criteria->count();

        foreach ($mission->criteria as $c) {
            $row = $this->buildForCriterion($user, $mission, $c);
            if (!empty($row['done'])) $doneCount++;
            $criteria[] = $row;
        }

        $percent = $total > 0 ? (int) round(($doneCount / $total) * 100) : 0;

        return [
            'percent' => $percent,
            'done' => $doneCount,
            'total' => $total,
            'criteria' => $criteria,
        ];
    }

    private function buildForCriterion(User $user, Mission $mission, MissionCriteria $c): array
    {
        $type = strtolower((string) $c->type);
        $cfg  = (array) $c->config_json;

        return match ($type) {
            'completion' => $this->completionProgress($user, $cfg),
            'score'      => $this->scoreProgress($user, $cfg),
            'attendance' => $this->attendanceProgress($user, $cfg),
            'sequence'   => $this->sequenceProgress($user, $cfg),
            'time'       => $this->timeProgress($cfg),
            default      => [
                'type' => $type,
                'label' => 'Syarat khusus',
                'percent' => 0,
                'done' => false,
                'items' => [],
                'items_total' => 0,
            ],
        };
    }

    private function completionProgress(User $user, array $cfg): array
    {
        $target = strtolower((string) ($cfg['target'] ?? 'assignment'));
        $min    = (int) ($cfg['min'] ?? 0);

        if ($target === 'assignment') {
            $ids = $this->intList($cfg['assignment_ids'] ?? []);
            $items = $this->assignmentItems($ids);
            $doneIds = $this->completedAssignmentIds($user, $ids);
            return $this->progressWithItems('Selesaikan Tugas', $items, $doneIds, $min);
        }

        if ($target === 'material') {
            $ids = $this->intList($cfg['material_ids'] ?? []);
            $items = $this->materialItems($ids);
            $doneIds = $this->completedMaterialIds($user, $ids);
            return $this->progressWithItems('Selesaikan Materi', $items, $doneIds, $min);
        }

        if ($target === 'program') {
            $ids = $this->intList($cfg['program_ids'] ?? []);
            $items = $this->programItems($ids);

            $doneIds = [];
            foreach ($ids as $pid) {
                $program = $this->programCache[$pid] ?? null;
                if (!$program) continue;
                $prog = Program::find($pid);
                if (!$prog) continue;
                $progProgress = $this->programCompletion->assignmentProgress($user, $prog);
                if ($progProgress['completed']) {
                    $doneIds[] = $pid;
                }
                $items[$pid]['meta'] = $progProgress['done'].'/'.$progProgress['total'].' tugas';
            }

            return $this->progressWithItems('Selesaikan Program', $items, $doneIds, $min);
        }

        return [
            'type' => 'completion',
            'label' => 'Selesaikan',
            'percent' => 0,
            'done' => false,
            'items' => [],
            'items_total' => 0,
        ];
    }

    private function scoreProgress(User $user, array $cfg): array
    {
        $min  = isset($cfg['min_score']) ? (float) $cfg['min_score'] : 0.0;
        $any  = (bool) ($cfg['any'] ?? false);
        $aids = $this->intList($cfg['assignment_ids'] ?? []);
        $pids = $this->intList($cfg['program_ids'] ?? []);

        $scoreCol = $this->scoreColumn();
        if (!$scoreCol) {
            return [
                'type' => 'score',
                'label' => 'Nilai Rata-rata',
                'percent' => 0,
                'done' => false,
                'items' => [],
                'items_total' => 0,
                'summary' => 'Kolom nilai tidak ditemukan.',
            ];
        }

        $items = [];
        $groupResults = [];
        $groupPercents = [];
        $summaries = [];

        if (!empty($aids)) {
            $avgA = (float) DB::table('assignment_submissions')
                ->where('student_id', $user->id)
                ->whereIn('assignment_id', $aids)
                ->whereNotNull($scoreCol)
                ->avg($scoreCol);
            $groupResults[] = $avgA >= $min;
            $groupPercents[] = $min > 0 ? min(100, (int) round(($avgA / $min) * 100)) : 0;
            $summaries[] = 'Rata-rata tugas: '.number_format($avgA, 2);

            $grades = DB::table('assignment_submissions')
                ->select('assignment_id', DB::raw("MAX($scoreCol) as max_score"))
                ->where('student_id', $user->id)
                ->whereIn('assignment_id', $aids)
                ->groupBy('assignment_id')
                ->get()
                ->pluck('max_score', 'assignment_id')
                ->map(fn ($v) => (float) $v)
                ->all();

            $map = $this->assignmentItems($aids);
            foreach ($aids as $id) {
                $items[] = [
                    'id' => $id,
                    'label' => $map[$id]['title'] ?? ('Tugas #'.$id),
                    'done' => isset($grades[$id]) && $grades[$id] >= $min,
                    'meta' => isset($grades[$id]) ? number_format($grades[$id], 2) : '—',
                ];
            }
        }

        if (!empty($pids)) {
            $avgP = (float) DB::table('assignment_submissions')
                ->where('student_id', $user->id)
                ->whereIn('assignment_id', function ($sub) use ($pids) {
                    $sub->from('assignments')->select('id')->whereIn('program_id', $pids);
                })
                ->whereNotNull($scoreCol)
                ->avg($scoreCol);
            $groupResults[] = $avgP >= $min;
            $groupPercents[] = $min > 0 ? min(100, (int) round(($avgP / $min) * 100)) : 0;
            $summaries[] = 'Rata-rata program: '.number_format($avgP, 2);

            $progMap = $this->programItems($pids);
            foreach ($pids as $pid) {
                $progAvg = (float) DB::table('assignment_submissions')
                    ->where('student_id', $user->id)
                    ->whereIn('assignment_id', function ($sub) use ($pid) {
                        $sub->from('assignments')->select('id')->where('program_id', $pid);
                    })
                    ->whereNotNull($scoreCol)
                    ->avg($scoreCol);
                $items[] = [
                    'id' => $pid,
                    'label' => $progMap[$pid]['title'] ?? ('Program #'.$pid),
                    'done' => $progAvg >= $min,
                    'meta' => $progAvg ? number_format($progAvg, 2) : '—',
                ];
            }
        }

        if (empty($groupResults)) {
            return [
                'type' => 'score',
                'label' => 'Nilai Rata-rata',
                'percent' => 0,
                'done' => false,
                'items' => [],
                'items_total' => 0,
            ];
        }

        $percent = !empty($groupPercents) ? (int) round(array_sum($groupPercents) / count($groupPercents)) : 0;
        $done = $any ? in_array(true, $groupResults, true) : !in_array(false, $groupResults, true);

        return [
            'type' => 'score',
            'label' => 'Nilai Rata-rata',
            'percent' => $percent,
            'done' => $done,
            'items' => $this->limitItems($items),
            'items_total' => count($items),
            'summary' => trim(implode(' · ', $summaries)).' / target '.number_format($min, 2),
        ];
    }

    private function attendanceProgress(User $user, array $cfg): array
    {
        $pids = $this->intList($cfg['program_ids'] ?? []);
        $minSessions = max(1, (int) ($cfg['min_sessions'] ?? 1));
        $status = (array) ($cfg['status'] ?? ['present', 'attended']);
        if (empty($status)) $status = ['present', 'attended'];

        $q = DB::table('attendances')->where('student_id', $user->id);
        if (!empty($pids)) {
            $q->whereIn('schedule_id', function ($sub) use ($pids) {
                $sub->from('schedules')->select('id')->whereIn('program_id', $pids);
            });
        }
        if (\App\Support\SchemaCache::hasColumn('attendances', 'status')) {
            $q->whereIn('status', $status);
        }

        $count = (int) $q->count();
        $percent = min(100, (int) round(($count / $minSessions) * 100));

        return [
            'type' => 'attendance',
            'label' => 'Kehadiran',
            'percent' => $percent,
            'done' => $count >= $minSessions,
            'items' => [],
            'items_total' => 0,
            'summary' => "{$count}/{$minSessions} kehadiran",
        ];
    }

    private function sequenceProgress(User $user, array $cfg): array
    {
        $req = (array) ($cfg['require_order'] ?? []);
        if (empty($req)) {
            return [
                'type' => 'sequence',
                'label' => 'Urutan Belajar',
                'percent' => 0,
                'done' => false,
                'items' => [],
                'items_total' => 0,
            ];
        }

        $items = [];
        $doneCount = 0;
        foreach ($req as $token) {
            $done = false;
            $label = $token;
            if (str_starts_with($token, 'material:')) {
                $id = (int) substr($token, 9);
                $label = $this->materialItems([$id])[$id]['title'] ?? ('Materi #'.$id);
                $done = in_array($id, $this->completedMaterialIds($user, [$id]), true);
            } elseif (str_starts_with($token, 'assignment:')) {
                $id = (int) substr($token, 11);
                $label = $this->assignmentItems([$id])[$id]['title'] ?? ('Tugas #'.$id);
                $done = in_array($id, $this->completedAssignmentIds($user, [$id]), true);
            }
            if ($done) $doneCount++;
            $items[] = ['label' => $label, 'done' => $done];
        }

        $percent = (int) round(($doneCount / count($req)) * 100);
        return [
            'type' => 'sequence',
            'label' => 'Urutan Belajar',
            'percent' => $percent,
            'done' => $doneCount >= count($req),
            'items' => $this->limitItems($items),
            'items_total' => count($items),
        ];
    }

    private function timeProgress(array $cfg): array
    {
        $before = $cfg['before'] ?? null;
        $label = $before ? "Selesai sebelum {$before}" : 'Syarat waktu';
        return [
            'type' => 'time',
            'label' => 'Batas Waktu',
            'percent' => 0,
            'done' => false,
            'items' => [],
            'items_total' => 0,
            'summary' => $label,
        ];
    }

    // ---------------------- Helpers ----------------------

    private function progressWithItems(string $label, array $itemsMap, array $doneIds, int $min): array
    {
        $ids = array_keys($itemsMap);
        $total = count($ids);
        if ($total === 0) {
            return [
                'type' => 'completion',
                'label' => $label,
                'percent' => 0,
                'done' => false,
                'items' => [],
                'items_total' => 0,
                'summary' => 'Belum ada item.',
            ];
        }

        $required = $min > 0 ? min($min, $total) : $total;
        $done = count(array_intersect($ids, $doneIds));
        $percent = $required > 0 ? min(100, (int) round(($done / $required) * 100)) : 0;

        $items = [];
        foreach ($ids as $id) {
            $items[] = [
                'id' => $id,
                'label' => $itemsMap[$id]['title'] ?? ('Item #'.$id),
                'done' => in_array($id, $doneIds, true),
                'meta' => $itemsMap[$id]['meta'] ?? null,
            ];
        }

        return [
            'type' => 'completion',
            'label' => $label,
            'percent' => $percent,
            'done' => $required > 0 ? $done >= $required : false,
            'items' => $this->limitItems($items),
            'items_total' => $total,
            'summary' => "{$done}/{$required} selesai",
        ];
    }

    private function assignmentItems(array $ids): array
    {
        $ids = $this->intList($ids);
        $missing = array_values(array_diff($ids, array_keys($this->assignmentCache)));
        if (!empty($missing)) {
            $rows = Assignment::query()->whereIn('id', $missing)->get(['id', 'title']);
            foreach ($rows as $r) {
                $this->assignmentCache[$r->id] = ['id' => $r->id, 'title' => $r->title ?? ('Tugas #'.$r->id)];
            }
        }
        return array_intersect_key($this->assignmentCache, array_flip($ids));
    }

    private function materialItems(array $ids): array
    {
        $ids = $this->intList($ids);
        $missing = array_values(array_diff($ids, array_keys($this->materialCache)));
        if (!empty($missing)) {
            $rows = Material::query()->whereIn('id', $missing)->get(['id', 'title']);
            foreach ($rows as $r) {
                $this->materialCache[$r->id] = ['id' => $r->id, 'title' => $r->title ?? ('Materi #'.$r->id)];
            }
        }
        return array_intersect_key($this->materialCache, array_flip($ids));
    }

    private function programItems(array $ids): array
    {
        $ids = $this->intList($ids);
        $missing = array_values(array_diff($ids, array_keys($this->programCache)));
        if (!empty($missing)) {
            $rows = Program::query()->whereIn('id', $missing)->get(['id', 'title', 'level', 'classroom_id']);
            foreach ($rows as $r) {
                $this->programCache[$r->id] = [
                    'id' => $r->id,
                    'title' => $r->title ?? ('Program #'.$r->id),
                    'level' => $r->level,
                    'classroom_id' => $r->classroom_id,
                ];
            }
        }
        return array_intersect_key($this->programCache, array_flip($ids));
    }

    private function completedAssignmentIds(User $user, array $ids): array
    {
        if (empty($ids)) return [];
        $q = DB::table('assignment_submissions')
            ->where('student_id', $user->id)
            ->whereIn('assignment_id', $ids);
        if (\App\Support\SchemaCache::hasColumn('assignment_submissions', 'status')) {
            $q->whereIn('status', ['submitted', 'graded', 'completed', 'done']);
        } else {
            $q->whereNotNull('submitted_at');
        }
        return $q->distinct('assignment_id')->pluck('assignment_id')->map(fn ($v) => (int) $v)->all();
    }

    private function completedMaterialIds(User $user, array $ids): array
    {
        if (empty($ids)) return [];
        if (\App\Support\SchemaCache::hasTable('material_reads')) {
            $q = DB::table('material_reads')->where('user_id', $user->id)->whereIn('material_id', $ids);
            if (\App\Support\SchemaCache::hasColumn('material_reads', 'completed_at')) {
                $q->whereNotNull('completed_at');
            }
            return $q->distinct('material_id')->pluck('material_id')->map(fn ($v) => (int) $v)->all();
        }
        if (\App\Support\SchemaCache::hasTable('activity_logs') && \App\Support\SchemaCache::hasColumn('activity_logs', 'details')) {
            return DB::table('activity_logs')
                ->where('user_id', $user->id)
                ->whereIn('action', ['material_viewed', 'material.read'])
                ->whereIn('details->material_id', $ids)
                ->distinct('details->material_id')
                ->pluck('details->material_id')
                ->map(fn ($v) => (int) $v)
                ->all();
        }
        return [];
    }

    private function scoreColumn(): ?string
    {
        if (\App\Support\SchemaCache::hasColumn('assignment_submissions', 'grade')) return 'grade';
        if (\App\Support\SchemaCache::hasColumn('assignment_submissions', 'score')) return 'score';
        return null;
    }

    private function intList($arr): array
    {
        return array_values(array_unique(array_map('intval', (array) $arr)));
    }

    private function limitItems(array $items, int $limit = 6): array
    {
        return array_slice($items, 0, $limit);
    }
}
