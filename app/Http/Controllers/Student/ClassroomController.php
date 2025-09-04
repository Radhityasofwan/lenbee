<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\User;
use App\Models\Mission;
use App\Models\UserMissionProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ClassroomController extends Controller
{
    /* =========================================================================
     | Helpers: schema guards
     * ========================================================================= */
    private array $colCache = [];

    private function hasCol(string $table, string $col): bool
    {
        $key = "$table.$col";
        if (!array_key_exists($key, $this->colCache)) {
            try { $this->colCache[$key] = Schema::hasColumn($table, $col); }
            catch (\Throwable) { $this->colCache[$key] = false; }
        }
        return $this->colCache[$key];
    }

    private function hasTable(string $table): bool
    {
        try { return Schema::hasTable($table); }
        catch (\Throwable) { return false; }
    }

    /* =========================================================================
     | INDEX: daftar kelas yang diikuti student + ringkas misi aktif/progress
     * ========================================================================= */
    public function index(Request $request)
    {
        $user = $request->user();

        // Ambil classrooms tempat student menjadi member
        $classrooms = Classroom::query()
            ->where('tenant_id', $user->tenant_id)
            ->whereHas('users', fn ($q) => $q->where('users.id', $user->id))
            ->with([
                'homeroomTeacher:id,name',
            ])
            ->orderBy('id', 'desc')
            ->get(['id','tenant_id','name','homeroom_teacher_id']);

        // Hitung misi aktif per classroom (scope: classroom)
        $missionTotals = $this->hasTable('missions')
            ? DB::table('missions')
                ->selectRaw('scope_id AS classroom_id, COUNT(*) AS total')
                ->where('scope_type', 'classroom')
                ->where('is_active', true)
                ->when($this->hasCol('missions','tenant_id'),
                    fn($q) => $q->where('tenant_id', $user->tenant_id))
                ->groupBy('scope_id')
                ->pluck('total', 'classroom_id')
            : collect();

        // Hitung progress misi user per classroom (completed)
        $missionDone = ($this->hasTable('user_mission_progress') && $this->hasTable('missions'))
            ? DB::table('user_mission_progress as ump')
                ->join('missions as m', 'm.id', '=', 'ump.mission_id')
                ->selectRaw('m.scope_id AS classroom_id, SUM(CASE WHEN ump.status = "completed" THEN 1 ELSE 0 END) AS done')
                ->where('ump.user_id', $user->id)
                ->where('m.scope_type', 'classroom')
                ->when($this->hasCol('missions','tenant_id'),
                    fn($q) => $q->where('m.tenant_id', $user->tenant_id))
                ->groupBy('m.scope_id')
                ->pluck('done', 'classroom_id')
            : collect();

        // Jumlah teman sekelas per classroom
        $classmatesCount = $this->hasTable('classroom_user')
            ? DB::table('classroom_user')
                ->selectRaw('classroom_id, COUNT(*) AS cnt')
                ->when($this->hasCol('classroom_user','tenant_id'),
                    fn($q) => $q->where('tenant_id', $user->tenant_id))
                ->groupBy('classroom_id')
                ->pluck('cnt', 'classroom_id')
            : collect();

        // Gabungkan ringkasan per classroom
        $summaries = [];
        foreach ($classrooms as $c) {
            $cid = (int) $c->id;
            $summaries[$cid] = [
                'missions_done'  => (int) ($missionDone[$cid] ?? 0),
                'missions_total' => (int) ($missionTotals[$cid] ?? 0),
                'classmates'     => max(0, ((int) ($classmatesCount[$cid] ?? 0)) - 1), // exclude self
            ];
        }

        return view('student.classrooms.index', [
            'classrooms' => $classrooms,
            'summaries'  => $summaries,
        ]);
    }

    /* =========================================================================
     | SHOW: detail kelas → wali kelas, level saya (pivot), teman sekelas, misi
     * ========================================================================= */
    public function show(Request $request, Classroom $classroom)
    {
        $user = $request->user();

        // Guard: student harus menjadi member classroom
        abort_unless(
            $classroom->users()->where('users.id', $user->id)->exists(),
            403
        );

        // Muat wali kelas (homeroom)
        $classroom->load(['homeroomTeacher:id,name,email,avatar_path']);

        // Level siswa pada pivot classroom_user (jika ada kolom level di pivot)
        $myLevel = null;
        if ($this->hasTable('classroom_user') && $this->hasCol('classroom_user','level')) {
            $pivotRow = DB::table('classroom_user')
                ->where('classroom_id', $classroom->id)
                ->where('user_id', $user->id)
                ->when($this->hasCol('classroom_user','tenant_id'),
                    fn($q) => $q->where('tenant_id', $user->tenant_id))
                ->first();
            $myLevel = $pivotRow->level ?? null;
        }

        // Daftar teman sekelas (kecuali diri sendiri) — paginated
        $classmates = User::query()
            ->select('users.id','users.name','users.email','users.avatar_path')
            ->where('users.tenant_id', $user->tenant_id)
            ->whereHas('classrooms', fn ($q) => $q->where('classrooms.id', $classroom->id))
            ->where('users.id', '!=', $user->id)
            ->orderBy('users.name')
            ->paginate(20, ['*'], 'cm_page')
            ->withQueryString();

        // Misi aktif pada scope classroom ini (+ progress user)
        $missions = Mission::query()
            ->where('scope_type', 'classroom')
            ->where('scope_id', $classroom->id)
            ->where('is_active', true)
            ->when($this->hasCol('missions','tenant_id'),
                fn($q) => $q->where('tenant_id', $user->tenant_id))
            ->with([
                'criteria:id,mission_id,type,config_json',
                'rewards:id,mission_id,type,params_json',
            ])
            ->orderBy('id','desc')
            ->paginate(12, ['*'], 'ms_page')
            ->withQueryString();

        // Progress user untuk misi-misi yang sedang ditampilkan
        $progress = collect();
        if ($missions->count() > 0) {
            $missionIds = $missions->pluck('id')->all();
            $progress = UserMissionProgress::query()
                ->where('user_id', $user->id)
                ->whereIn('mission_id', $missionIds)
                ->get()
                ->keyBy('mission_id');
        }

        return view('student.classrooms.show', [
            'classroom' => $classroom,
            'homeroom'  => $classroom->homeroomTeacher,
            'myLevel'   => $myLevel,
            'classmates'=> $classmates,
            'missions'  => $missions,
            'progress'  => $progress,
        ]);
    }
}
