<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Mission;
use App\Models\Program;
use App\Models\UserMissionProgress;
use App\Services\MissionProgressService;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    /**
     * Daftar kelas yang diikuti siswa + ringkas progress misi per kelas.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $classrooms = Classroom::query()
            ->where('tenant_id', $user->tenant_id)
            ->whereHas('users', fn ($q) => $q->where('users.id', $user->id))
            ->with([
                'users' => fn($q) => $q->where('users.id', $user->id),
                'programs:id,classroom_id,title,level',
                'homeroomTeacher:id,name',
            ])
            ->orderByDesc('id')
            ->get(['id','tenant_id','name','homeroom_teacher_id']);

        $progressByClass = [];

        // Get student's highest level across all classrooms
        $studentLevel = 'basic';
        foreach ($classrooms as $c) {
            $pl = optional($c->users->first())->pivot->level;
            if ($pl) {
                $order = ['basic'=>0,'intermediate'=>1,'advance'=>2];
                if (($order[strtolower($pl)] ?? 0) > ($order[$studentLevel] ?? 0)) {
                    $studentLevel = strtolower($pl);
                }
            }
        }
        $allowedLevels = ['basic'];
        if ($studentLevel === 'intermediate' || $studentLevel === 'advance') $allowedLevels = ['basic','intermediate'];
        if ($studentLevel === 'advance') $allowedLevels = ['basic','intermediate','advance'];

        foreach ($classrooms as $c) {
            // ambil mission aktif yang berlaku untuk kelas ini + filter level
            $missionIds = Mission::query()
                ->select('missions.id')
                ->where('missions.tenant_id', $user->tenant_id)
                ->where('missions.is_active', true)
                ->where(function ($w) use ($c) {
                    $w->where('missions.scope_type', Mission::SCOPE_GLOBAL)
                      ->orWhere(function ($q) use ($c) {
                          $q->where('missions.scope_type', Mission::SCOPE_CLASSROOM)
                            ->where('missions.scope_id', $c->id);
                      })
                      ->orWhere(function ($q) use ($c) {
                          $q->where('missions.scope_type', Mission::SCOPE_PROGRAM)
                            ->whereIn('missions.scope_id', function ($sub) use ($c) {
                                $sub->from((new Program)->getTable())
                                    ->select('id')
                                    ->where('classroom_id', $c->id);
                            });
                      });
                })
                ->where(function ($q) use ($allowedLevels) {
                    $q->whereNull('missions.promotion_level')
                      ->orWhereIn('missions.promotion_level', $allowedLevels);
                })
                ->pluck('id');

        $total = $missionIds->count();

        $done = $total > 0
            ? UserMissionProgress::query()
                ->where('user_id', $user->id)
                ->whereIn('mission_id', $missionIds)
                ->where('status', UserMissionProgress::STATUS_COMPLETED)
                ->count()
            : 0;

            $progressByClass[$c->id] = [$done, $total];
        }

        return view('student.classrooms.index', [
            'classrooms'      => $classrooms,
            'progressByClass' => $progressByClass,
        ]);
    }

    /**
     * Detail kelas untuk siswa: program, misi (visible), progress, jadwal, level pivot.
     */
    public function show(Request $request, Classroom $classroom)
{
    $user = $request->user();

    // Tenant guard + policy (policy sudah izinkan anggota kelas)
    abort_unless($classroom->tenant_id === $user->tenant_id, 404);
    $this->authorize('view', $classroom);

    // Program pada kelas ini — filter by classroom AND student level
    $programs = $classroom->programs()
        ->select('id','classroom_id','title','level')
        ->visibleTo($user)
        ->orderByDesc('id')
        ->get();

    // === FIX: jangan pakai visibleTo() di sini; filter eksplisit GLOBAL/CLASSROOM/PROGRAM ===
    $missions = Mission::query()
        ->select('missions.*') // pastikan FROM eksplisit
        ->where('missions.tenant_id', $user->tenant_id)
        ->where('missions.is_active', true)
        ->where(function ($w) use ($classroom) {
            // GLOBAL
            $w->where('missions.scope_type', Mission::SCOPE_GLOBAL)

              // CLASSROOM = kelas ini
              ->orWhere(function ($q) use ($classroom) {
                  $q->where('missions.scope_type', Mission::SCOPE_CLASSROOM)
                    ->where('missions.scope_id', $classroom->id);
              })

              // PROGRAM = milik kelas ini (pakai subquery agar FROM jelas)
              ->orWhere(function ($q) use ($classroom) {
                  $q->where('missions.scope_type', Mission::SCOPE_PROGRAM)
                    ->whereIn('missions.scope_id', function ($sub) use ($classroom) {
                        $sub->from((new Program)->getTable())
                            ->select('id')
                            ->where('classroom_id', $classroom->id);
                    });
              });
        })
        ->with([
            'criteria:id,mission_id,type,config_json',
            'rewards:id,mission_id,type,config_json',
            'progresses' => fn($p) => $p->where('user_id', $user->id),
        ])
        ->orderByDesc('missions.id')
        ->get();

    // Progress: mission_id => record (default in_progress bila belum ada)
    $progress = $missions->mapWithKeys(fn($m) => [
        $m->id => $m->progresses->first()
            ?? (object)['status' => UserMissionProgress::STATUS_IN_PROGRESS],
    ]);

    // Jadwal terdekat — filter by classroom AND student level
    $upcoming = $classroom->programs()
        ->visibleTo($user)
        ->with(['schedules' => fn($q) => $q->orderBy('start_time','asc')->limit(5)])
        ->get();

    // Level siswa pada pivot (untuk badge di hero)
    $pivotLevel = optional(
        $classroom->users()->where('users.id', $user->id)->first()
    )->pivot->level;

    // Filter missions by student's level: only show missions up to student's level
    $studentLevel = $pivotLevel ? strtolower($pivotLevel) : 'basic';
    $levelOrder = ['basic' => 0, 'intermediate' => 1, 'advance' => 2];
    $studentLevelIdx = $levelOrder[$studentLevel] ?? 0;

    $missions = $missions->filter(function ($m) use ($levelOrder, $studentLevelIdx) {
        $missionLevel = $m->promotion_level ? strtolower($m->promotion_level) : 'basic';
        $missionLevelIdx = $levelOrder[$missionLevel] ?? 0;
        return $missionLevelIdx <= $studentLevelIdx;
    })->values();

    // Enriched mission cards (like missions index page)
    $missionCards = $missions->map(function (Mission $m) use ($user, $progress) {
        $p = $progress->get($m->id);
        $status = $p->status ?? 'pending';
        $done = $status === UserMissionProgress::STATUS_COMPLETED || $status === 'rewarded';

        $scopeText = match ($m->scope_type) {
            Mission::SCOPE_CLASSROOM => 'Kelas: '.($m->classroom->name ?? '#'.$m->scope_id),
            Mission::SCOPE_PROGRAM   => 'Program: '.($m->program->title ?? '#'.$m->scope_id),
            default => 'Berlaku Umum',
        };

        return (object)[
            'id'         => $m->id,
            'name'       => $m->name,
            'desc'       => $m->description,
            'level'      => $m->promotion_level,
            'scope_text' => $scopeText,
            'status'     => $status,
            'completed'  => $done,
            'rewards'    => $m->rewards->map(fn($r) => $r->displayText())->filter()->values(),
        ];
    })->values();

    $criteriaProgress = app(MissionProgressService::class)->buildForMissions($user, $missions);

    return view('student.classrooms.show', compact(
        'classroom', 'programs', 'missions', 'progress', 'upcoming', 'pivotLevel', 'criteriaProgress', 'missionCards'
    ));
}
}
