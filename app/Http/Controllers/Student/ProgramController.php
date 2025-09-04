<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProgramController extends Controller
{
    /**
     * GET /student/programs
     * Daftar program yang terlihat untuk siswa, terkunci oleh classroom & level.
     * - Filter: q (search judul), classroom_id (opsional).
     * - Hanya program aktif (is_active=true bila kolomnya ada).
     */
    public function index(Request $request)
    {
        $student = $request->user();

        $q           = trim((string) $request->query('q', ''));
        $classroomId = (int) $request->query('classroom_id', 0);

        $programs = Program::query()
            ->visibleTo($student)
            ->when($classroomId > 0, fn ($qr) => $qr->where('classroom_id', $classroomId))
            ->when($q !== '', fn ($qr) => $qr->where('title', 'like', "%{$q}%"))
            ->when($this->hasColumn('programs', 'is_active'), fn ($qr) => $qr->where('is_active', true))
            ->with([
                'classroom:id,name,homeroom_teacher_id',
                'user:id,name', // creator
            ])
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        // Ambil level siswa per classroom untuk badge/info di list
        $levelsByClassroom = $this->levelsByClassroom($student->id, $student->tenant_id);

        return view('student.programs.index', [
            'programs'          => $programs,
            'q'                 => $q,
            'classroomId'       => $classroomId,
            'levelsByClassroom' => $levelsByClassroom,
        ]);
    }

    /**
     * GET /student/programs/{program}
     * Detail program + daftar materi & tugas yang terkunci oleh level.
     * - Materi/Tugas tampil jika level-nya NULL (ikut program) atau cocok dengan allowedLevels siswa.
     * - allowedLevels diturunkan dari:
     *   a) level program (jika di-set) → hanya level itu
     *   b) level siswa pada classroom program (pivot classroom_user.level)
     *   c) kalau program tanpa classroom/level → semua level diizinkan
     */
    public function show(Request $request, int $programId)
    {
        $student = $request->user();

        $program = Program::query()
            ->visibleTo($student)
            ->with(['classroom:id,name', 'user:id,name'])
            ->findOrFail($programId);

        // Tentukan level yang diizinkan untuk siswa pada program ini
        [$allowedLevels, $pivotLevel, $programLevel] = $this->resolveAllowedLevels($student->id, $student->tenant_id, $program);

        // page sizes
        $materialsPerPage   = (int) $request->query('materials_size', 10);
        $assignmentsPerPage = (int) $request->query('assignments_size', 10);

        // Materials (ikut program & filter level)
        $materials = $program->materials()
            ->ordered('asc')
            ->where(function ($q) use ($allowedLevels) {
                $q->whereNull('level');
                if (!empty($allowedLevels)) {
                    $q->orWhereIn('level', $allowedLevels);
                }
            })
            ->paginate($materialsPerPage, ['*'], 'materials_page')
            ->withQueryString();

        // Assignments (ikut program & filter level)
        $assignments = $program->assignments()
            ->when($this->hasColumn('assignments', 'due_date'),
                fn($q) => $q->orderBy('due_date', 'asc')->orderBy('id', 'asc'),
                fn($q) => $q->orderBy('id', 'asc'))
            ->where(function ($q) use ($allowedLevels) {
                $q->whereNull('level');
                if (!empty($allowedLevels)) {
                    $q->orWhereIn('level', $allowedLevels);
                }
            })
            ->paginate($assignmentsPerPage, ['*'], 'assignments_page')
            ->withQueryString();

        return view('student.programs.show', [
            'program'      => $program,
            'materials'    => $materials,
            'assignments'  => $assignments,
            'pivotLevel'   => $pivotLevel,    // level siswa di classroom (jika ada)
            'programLevel' => $programLevel,  // level program (jika di-set)
            'allowed'      => $allowedLevels, // final allowed levels
        ]);
    }

    /* ======================================================================
       ===============        INTERNAL HELPERS (CONSISTEN)      ==============
       ====================================================================== */

    /** Cek cepat ketersediaan kolom (tanpa menimbulkan error). */
    private function hasColumn(string $table, string $column): bool
    {
        try { return \Schema::hasColumn($table, $column); } catch (\Throwable) { return false; }
    }

    /**
     * Ambil level siswa per classroom dari pivot classroom_user.level
     * return: [ classroom_id => 'basic|intermediate|advance|null' ]
     */
    private function levelsByClassroom(int $userId, int $tenantId): array
    {
        if (!\Schema::hasTable('classroom_user')) return [];

        $q = DB::table('classroom_user')->where('user_id', $userId);
        if ($this->hasColumn('classroom_user', 'tenant_id')) {
            $q->where('tenant_id', $tenantId);
        }

        if ($this->hasColumn('classroom_user', 'level')) {
            return $q->pluck('level', 'classroom_id')
                ->map(fn ($v) => $v ? strtolower($v) : null)
                ->all();
        }

        // tanpa kolom level, hanya menandakan membership
        $ids = $q->pluck('classroom_id')->all();
        return array_fill_keys(array_map('intval', $ids), null);
    }

    /**
     * Tentukan allowedLevels untuk siswa pada suatu program.
     * - Jika program->level terisi → allowed = [programLevel]
     * - Jika program->classroom_id ada → ambil level siswa pada classroom tsb (pivot). Jika null → semua level diizinkan.
     * - Jika program umum (classroom_id null) dan level null → semua level diizinkan.
     */
    private function resolveAllowedLevels(int $userId, int $tenantId, Program $program): array
    {
        $programLevel = $program->level ? strtolower($program->level) : null;

        // Jika program sudah menetapkan level, kunci ke level itu
        if ($programLevel) {
            return [[ $programLevel ], null, $programLevel];
        }

        // Program tanpa level → lihat membership level siswa pada classroom program
        $pivotLevel = null;
        if ($program->classroom_id) {
            $levels = $this->levelsByClassroom($userId, $tenantId);
            $pivotLevel = $levels[$program->classroom_id] ?? null;
        }

        // Jika siswa punya level spesifik di classroom → pakai itu
        if ($pivotLevel) {
            return [[ strtolower($pivotLevel) ], $pivotLevel, null];
        }

        // Default: semua level diizinkan (konten level-null tetap lolos oleh whereNull)
        return [[ 'basic', 'intermediate', 'advance' ], null, null];
    }
}
