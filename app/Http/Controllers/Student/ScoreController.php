<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{ Program, Score };
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ScoreController extends Controller
{
    /**
     * GET /student/scores
     * Daftar & ringkasan nilai siswa — TERKUNCI oleh classroom + level.
     */
    public function index(Request $request)
    {
        $student  = $request->user();
        $tenantId = (int) $student->tenant_id;
        $userId   = (int) $student->id;

        $programFilter = (int) $request->query('program_id', 0);
        $q             = trim((string) $request->query('q', ''));

        // ============================
        // 1) Program visible & level map
        // ============================
        $visibleProgramIds = $this->visibleProgramIds($student);                 // Collection<int>
        $allowedLevelsMap  = $this->allowedLevelsPerProgram($student, $visibleProgramIds); // [pid => [levels]]

        // Filter 'program_id' harus berada dalam visible set
        if ($programFilter && !$visibleProgramIds->contains($programFilter)) {
            // jika tidak valid, kosongkan filter agar tidak bocor data
            $programFilter = 0;
        }

        // ============================
        // 2) Base query (terkunci tenant + program visible + level)
        // ============================
        $base = Score::query()
            ->when($this->hasCol('scores', 'tenant_id'), fn ($q2) => $q2->where('tenant_id', $tenantId))
            ->where('student_id', $userId)
            // Pastikan Score terkait program visible
            ->when($this->hasCol('scores', 'program_id'),
                fn ($q2) => $q2->whereIn('program_id', $visibleProgramIds),
                // bila tak ada kolom program_id di scores → filter via assignment.program
                fn ($q2) => $q2->whereHas('assignment', fn ($qa) => $qa->whereIn('program_id', $visibleProgramIds))
            )
            // Filter judul assignment
            ->when($q !== '', fn ($q2) => $q2->whereHas('assignment', fn ($qa) => $qa->where('title', 'like', "%{$q}%")))
            // Filter program_id spesifik
            ->when($programFilter > 0 && $this->hasCol('scores', 'program_id'),
                fn ($q2) => $q2->where('program_id', $programFilter))
            ->when($programFilter > 0 && !$this->hasCol('scores', 'program_id'),
                fn ($q2) => $q2->whereHas('assignment', fn ($qa) => $qa->where('program_id', $programFilter)));

        // Terapkan filter level (assignment.level override program.level)
        $base = $this->applyLevelFilter($base, $allowedLevelsMap);

        // ============================
        // 3) Statistik
        // ============================
        $avgScore   = round((float) (clone $base)->avg('score'), 2);
        $totalCount =        (clone $base)->count();
        $passCount  =        (clone $base)->where('score', '>=', 60)->count();
        $passRate   = $totalCount > 0 ? round($passCount / $totalCount * 100, 1) : 0.0;

        // ============================
        // 4) List data
        // ============================
        $scores = (clone $base)
            ->with([
                'assignment:id,title,program_id',
                'assignment.program:id,title',
                'program:id,title', // jika relasi & kolom ada
            ])
            ->when($this->hasCol('scores', 'recorded_at'),
                fn ($q2) => $q2->orderBy('recorded_at', 'desc'),
                fn ($q2) => $q2->latest()
            )
            ->paginate(15)
            ->withQueryString();

        // Opsi program: hanya yang visible
        $programOptions = Program::query()
            ->whereIn('id', $visibleProgramIds)
            ->orderBy('title')
            ->pluck('title', 'id');

        return view('student.scores.index', [
            'scores'         => $scores,
            'programOptions' => $programOptions,
            'filters'        => ['program_id' => $programFilter, 'q' => $q],
            'avgScore'       => $avgScore,
            'passRate'       => $passRate,
        ]);
    }

    /* =========================================================================
     |                                HELPERS
     * ========================================================================= */

    private function hasCol(string $table, string $col): bool
    {
        try { return Schema::hasColumn($table, $col); } catch (\Throwable) { return false; }
    }

    /**
     * Program IDs yang terlihat oleh siswa sesuai Policy (tenant + classroom + level Program).
     * Menggunakan Eloquent scope Program::visibleTo($user) bila tersedia.
     */
    private function visibleProgramIds($student)
    {
        try {
            return Program::query()
                ->visibleTo($student)
                ->pluck('id');
        } catch (\Throwable) {
            return collect(); // fallback aman
        }
    }

    /**
     * Terapkan filter level ke query Score:
     * - join ke assignments untuk baca assignment.level dan program_id
     * - jika assignment.level null → pakai allowedLevelsMap[program_id]
     * - jika assignment.level ada → harus in allowed
     */
    private function applyLevelFilter($baseQuery, array $allowedLevelsMap)
    {
        // Bila tabel assignments tidak tersedia atau tidak punya kolom level/program_id, lewati
        if (!Schema::hasTable('assignments')) return $baseQuery;
        if (!$this->hasCol('assignments', 'program_id')) return $baseQuery;

        // Gunakan whereHas agar tetap Eloquent-friendly
        return $baseQuery->whereHas('assignment', function ($qa) use ($allowedLevelsMap) {
            // Tidak bisa langsung ekspresikan per-program array via SQL murni,
            // jadi kita batasi ke program_id yang memiliki allowedLevelsMap,
            // lalu cek level=Null OR level in allowed untuk program tsb.
            // Implementasi praktis: pecah menjadi OR-kelompok per bucket level.
            // Agar tetap efisien, kita kelompokkan program_id menurut allowed set unik.
            $buckets = $this->bucketProgramsByAllowedLevels($allowedLevelsMap);

            $qa->where(function ($w) use ($buckets) {
                // case: program_id tanpa constraint (tidak ada di map) → treat as bebas
                // namun secara konstruksi map selalu mengisi seluruh visible program.
                foreach ($buckets as $allowed => $programIds) {
                    $levels = $allowed === '*' ? null : explode('|', $allowed); // '*' = bebas
                    $w->orWhere(function ($w2) use ($programIds, $levels) {
                        $w2->whereIn('program_id', $programIds);
                        if (Schema::hasColumn('assignments', 'level')) {
                            if (is_array($levels)) {
                                // assignment.level null → lolos (bebas), ATAU berada di allowed list
                                $w2->where(function ($w3) use ($levels) {
                                    $w3->whereNull('level')
                                       ->orWhereIn(DB::raw('LOWER(level)'), array_map('strtolower', $levels));
                                });
                            } else {
                                // '*' : bebas, tidak perlu kondisi level
                            }
                        }
                    });
                }
            });
        });
    }

    /**
     * Buat bucket program -> allowedLevels unik untuk optimasi whereHas:
     * return: [ "basic|intermediate" => [pid1,pid2], "*" => [pid3,...] ]
     */
    private function bucketProgramsByAllowedLevels(array $allowedLevelsMap): array
    {
        $buckets = [];
        foreach ($allowedLevelsMap as $pid => $levels) {
            sort($levels);
            // '*' untuk bebas (basic|intermediate|advance semua = bebas pada filter assignment.level)
            $key = (count($levels) === 3 && empty(array_diff(['basic','intermediate','advance'], $levels))) ? '*' : implode('|', $levels);
            $buckets[$key] = $buckets[$key] ?? [];
            $buckets[$key][] = (int) $pid;
        }
        return $buckets;
    }

    /**
     * Bangun peta allowed levels per-program untuk siswa:
     * - Jika program.level ada → hanya level tsb
     * - Jika program.level null & ada classroom_id → ambil pivot classroom_user.level siswa
     * - Jika tidak ada keduanya → bebas (basic|intermediate|advance)
     *
     * @return array<int, string[]> [program_id => [allowedLevels]]
     */
    private function allowedLevelsPerProgram($student, $programIds): array
    {
        if ($programIds->isEmpty()) return [];

        // Ambil (id, classroom_id, level) dari tabel programs (hemat query)
        $programRows = Program::query()
            ->whereIn('id', $programIds)
            ->get(['id','classroom_id','level']);

        // Ambil level pivot untuk semua classroom_id unik
        $pivotLevels = [];
        $classroomIds = $programRows->pluck('classroom_id')->filter()->unique()->values();
        if ($classroomIds->isNotEmpty() && Schema::hasTable('classroom_user')) {
            $qr = DB::table('classroom_user')
                ->whereIn('classroom_id', $classroomIds)
                ->where('user_id', $student->id);

            if (Schema::hasColumn('classroom_user','tenant_id')) {
                $qr->where('tenant_id', $student->tenant_id);
            }

            if (Schema::hasColumn('classroom_user','level')) {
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
