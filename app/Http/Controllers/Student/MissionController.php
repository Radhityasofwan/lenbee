<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Mission, UserMissionProgress, ActivityLog};
use App\Services\MissionProgressService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MissionController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Optional filter: by classroom / program / level
        $classroomId = $request->integer('classroom_id') ?: null;
        $levelFilter = $request->string('level')->toString() ?: null; // basic|intermediate|advance

        $missions = Mission::query()
            ->visibleTo($user, true)
            ->when($classroomId, fn($q) =>
                $q->where(function($w) use ($classroomId) {
                    $w->where('scope_type', Mission::SCOPE_CLASSROOM)->where('scope_id', $classroomId)
                      ->orWhere(function($w2) use ($classroomId) {
                          $w2->where('scope_type', Mission::SCOPE_PROGRAM)
                             ->whereIn('scope_id', function($sub) use ($classroomId) {
                                 $sub->from('programs')->select('id')->where('classroom_id', $classroomId);
                             });
                      });
                })
            )
            ->when($levelFilter, fn($q) => $q->where('promotion_level', $levelFilter))
            ->with([
                'progresses' => fn($p) => $p->where('user_id', $user->id)->latest('id'),
                'classroom:id,name',
                'program:id,title,classroom_id',
                'rewards:id,mission_id,type,config_json',
            ])
            ->orderByRaw("CASE scope_type
                WHEN '".Mission::SCOPE_CLASSROOM."' THEN 0
                WHEN '".Mission::SCOPE_PROGRAM."' THEN 1
                ELSE 2 END")
            ->latest('id')
            ->get()
            // Deduplicate: student in multiple classrooms → show each mission once
            ->unique(fn($m) => $m->name . '|' . ($m->promotion_level ?? 'none'));

        // Siapkan data presentasi sederhana
        $cards = $missions->map(function (Mission $m) use ($user) {
            $progress = $m->progresses->first();
            $status   = $progress?->status ?? UserMissionProgress::STATUS_IN_PROGRESS; // belum ada → in_progress biar ada CTA
            $done     = $status === UserMissionProgress::STATUS_COMPLETED;

            // Teks ringkas sumber misi
            $scopeText = match ($m->scope_type) {
                Mission::SCOPE_CLASSROOM => 'Untuk Kelas: ' . ($m->classroom->name ?? '#'.$m->scope_id),
                Mission::SCOPE_PROGRAM   => 'Untuk Program: ' . ($m->program->title ?? '#'.$m->scope_id),
                default                  => 'Berlaku Umum',
            };

            return (object) [
                'id'          => $m->id,
                'name'        => $m->name,
                'desc'        => $m->description,
                'level'       => $m->promotion_level, // bisa null
                'scope_text'  => $scopeText,
                'status'      => $status,
                'completed'   => $done,
                'rewards'     => $m->rewards->map(fn($r) => $r->displayText())->filter()->values(),
            ];
        });

        // Grouping opsional: berdasarkan level promosi supaya terlihat “syarat kenaikan”
        $grouped = $cards->groupBy(fn($c) => $c->level ?: 'umum');

        return view('student.missions.index', [
            'grouped'      => $grouped,
            'classroomId'  => $classroomId,
            'levelFilter'  => $levelFilter,
        ]);
    }

    public function show(Mission $mission)
    {
        $user = Auth::user();

        // Pastikan visible untuk siswa ini
        abort_unless(
            Mission::query()->whereKey($mission->id)->visibleTo($user, true)->exists(),
            403
        );

        $mission->load([
            'criteria:id,mission_id,type,config_json',
            'rewards:id,mission_id,type,config_json',
            'progresses' => fn($p) => $p->where('user_id', $user->id)->latest('id'),
            'classroom:id,name',
            'program:id,title,classroom_id',
        ]);

        $progress = $mission->startOrGetProgress($user); // buat jika belum ada
        $criteriaProgress = app(MissionProgressService::class)->buildForMission($user, $mission);

        $progressLogs = collect();
        if (\App\Support\SchemaCache::hasTable('activity_logs')) {
            $progressLogs = ActivityLog::query()
                ->where('user_id', $user->id)
                ->whereIn('action', ['mission_progress', 'mission_completed', 'mission_level_up'])
                ->where('details->mission_id', $mission->id)
                ->latest('id')
                ->take(12)
                ->get();
        }

        return view('student.missions.show', compact('mission', 'progress', 'criteriaProgress', 'progressLogs'));
    }
}
