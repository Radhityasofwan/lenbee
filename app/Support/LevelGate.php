<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * LevelGate
 * --------------------------------------------------------------------------
 * Helper utilitas satu pintu untuk MENGUNCI visibilitas konten berdasarkan:
 * - Multi-tenant
 * - Keanggotaan classroom siswa
 * - Levelisasi konten (basic|intermediate|advance) via {program, material, assignment}
 *
 * Prinsip:
 * - program.level            : membatasi program di classroom -> hanya siswa dengan level pivot yang sama
 * - material/assignment.level: override; jika NULL maka ikut program.level; jika program.level NULL → bebas
 * - program.classroom_id NULL: konten umum → bebas (tetap tenant-locked)
 *
 * Catatan:
 * - Aman terhadap skema bertahap (cek \App\Support\SchemaCache::hasTable/hasColumn).
 * - Cache in-memory per-request untuk meminimalkan query.
 * - Tidak memaksa policy; hanya pembatas Builder atau checker boolean.
 */
class LevelGate
{
    /** @var array<string,mixed> */
    protected static array $cache = [
        // per user
        'classroomsByUser' => [],      // [userId => [classroomId, ...]]
        'levelsByUser'     => [],      // [userId => [classroomId => level|null]]
        'flatLevelsByUser' => [],      // [userId => [level, ...] (unique, non-null)]
    ];

    // ---------------------------------------------------------------------
    //  Low-level schema guards
    // ---------------------------------------------------------------------
    public static function hasTable(string $table): bool
    {
        try { return \App\Support\SchemaCache::hasTable($table); } catch (\Throwable $e) { return false; }
    }

    public static function hasCol(string $table, string $col): bool
    {
        try { return \App\Support\SchemaCache::hasColumn($table, $col); } catch (\Throwable $e) { return false; }
    }

    // ---------------------------------------------------------------------
    //  Classroom membership & level cache
    // ---------------------------------------------------------------------
    /**
     * Ambil daftar classroom_id yang diikuti user (tenant-aware jika kolom tersedia).
     * @return int[]
     */
    public static function classroomIdsFor(User $user): array
    {
        $uid = (int) $user->id;
        if (isset(self::$cache['classroomsByUser'][$uid])) {
            return self::$cache['classroomsByUser'][$uid];
        }

        $ids = [];
        if (self::hasTable('classroom_user')) {
            $q = DB::table('classroom_user')->where('user_id', $uid);
            if (self::hasCol('classroom_user', 'tenant_id')) {
                $q->where('tenant_id', $user->tenant_id);
            }
            $ids = $q->pluck('classroom_id')->map(fn ($v) => (int) $v)->unique()->values()->all();
        }

        return self::$cache['classroomsByUser'][$uid] = $ids;
    }

    /**
     * Ambil peta level siswa per classroom dari pivot (kolom 'level' opsional).
     * @return array<int, string|null>  [classroom_id => level|null]
     */
    public static function levelsByClassroomFor(User $user): array
    {
        $uid = (int) $user->id;
        if (isset(self::$cache['levelsByUser'][$uid])) {
            return self::$cache['levelsByUser'][$uid];
        }

        $map = [];
        if (self::hasTable('classroom_user')) {
            $q = DB::table('classroom_user')->where('user_id', $uid);
            if (self::hasCol('classroom_user', 'tenant_id')) {
                $q->where('tenant_id', $user->tenant_id);
            }

            $rows = $q->select([
                'classroom_id',
                self::hasCol('classroom_user', 'level') ? 'level' : DB::raw('NULL as level'),
            ])->get();

            foreach ($rows as $row) {
                $cid = (int) $row->classroom_id;
                $lvl = $row->level ? strtolower((string) $row->level) : null;
                $map[$cid] = $lvl;
            }
        }

        return self::$cache['levelsByUser'][$uid] = $map;
    }

    /**
     * Daftar level yang dimiliki siswa pada APAPUN classroom (non-null, unik).
     * @return string[]  e.g. ['basic','intermediate']
     */
    public static function flatLevelsFor(User $user): array
    {
        $uid = (int) $user->id;
        if (isset(self::$cache['flatLevelsByUser'][$uid])) {
            return self::$cache['flatLevelsByUser'][$uid];
        }

        $levels = array_values(array_filter(array_unique(array_map(
            fn ($v) => $v ? strtolower((string) $v) : null,
            self::levelsByClassroomFor($user)
        ))));

        return self::$cache['flatLevelsByUser'][$uid] = $levels;
    }

    // ---------------------------------------------------------------------
    //  Level logic helpers
    // ---------------------------------------------------------------------
    /**
     * Effective level untuk model (Material/Assignment punya accessor 'effective_level' di model).
     * - Jika properti/method 'effective_level' ada → pakai itu
     * - Jika tidak, coba kolom 'level'
     * - Jika tidak ada keduanya → null
     */
    public static function effectiveLevelOf(Model $model): ?string
    {
        // accessor (getEffectiveLevelAttribute) → $model->effective_level
        if (isset($model->effective_level)) {
            $val = $model->effective_level;
            return $val ? strtolower((string) $val) : null;
        }

        // method getEffectiveLevelAttribute()
        if (method_exists($model, 'getEffectiveLevelAttribute')) {
            try {
                $val = $model->getEffectiveLevelAttribute();
                return $val ? strtolower((string) $val) : null;
            } catch (\Throwable $e) { /* ignore */ }
        }

        // fallback kolom 'level' jika ada
        try {
            if (array_key_exists('level', $model->getAttributes())) {
                $val = $model->getAttribute('level');
                return $val ? strtolower((string) $val) : null;
            }
        } catch (\Throwable $e) { /* ignore */ }

        return null;
    }

    /**
     * Apakah konten pada level tertentu boleh diakses oleh siswa dengan level X?
     * Aturan:
     * - contentLevel NULL → bebas
     * - studentLevel NULL → bebas (anggap tidak menerapkan gating per siswa)
     * - keduanya terisi → harus sama (strict)
     */
    public static function allowsLevel(?string $contentLevel, ?string $studentLevel): bool
    {
        if (!$contentLevel) return true;              // konten tidak dibatasi level
        if (!$studentLevel) return true;              // siswa tidak memiliki level spesifik
        return strtolower($contentLevel) === strtolower($studentLevel);
    }

    /**
     * Promote level siswa pada classroom tertentu (atau semua classroom yang dia ikuti).
     * Tidak akan membuat membership baru jika belum ada.
     */
    public static function promoteTo(User $user, string $targetLevel, ?int $classroomId = null): void
    {
        if (!self::hasTable('classroom_user') || !self::hasCol('classroom_user', 'level')) return;

        $targetLevel = strtolower((string) $targetLevel);
        if (!in_array($targetLevel, ['basic', 'intermediate', 'advance'], true)) return;

        $q = DB::table('classroom_user')->where('user_id', $user->id);
        if (self::hasCol('classroom_user', 'tenant_id') && !empty($user->tenant_id)) {
            $q->where('tenant_id', $user->tenant_id);
        }
        if (!empty($classroomId)) {
            $q->where('classroom_id', (int) $classroomId);
        }

        $classroomIds = $q->pluck('classroom_id')->map(fn ($v) => (int) $v)->all();
        if (empty($classroomIds)) return;

        $update = ['level' => $targetLevel];
        if (self::hasCol('classroom_user', 'updated_at')) {
            $update['updated_at'] = now();
        }

        $uq = DB::table('classroom_user')->where('user_id', $user->id)->whereIn('classroom_id', $classroomIds);
        if (self::hasCol('classroom_user', 'tenant_id') && !empty($user->tenant_id)) {
            $uq->where('tenant_id', $user->tenant_id);
        }
        $uq->update($update);

        // reset cache
        $uid = (int) $user->id;
        unset(self::$cache['levelsByUser'][$uid], self::$cache['flatLevelsByUser'][$uid]);
    }

    // ---------------------------------------------------------------------
    //  Query filters
    // ---------------------------------------------------------------------
    /**
     * Filter query Program untuk STUDENT agar:
     * - Tenant-locked (jika kolom ada)
     * - Program umum (classroom_id NULL) selalu terlihat
     * - Program pada classroom membership siswa → terlihat
     * - Jika program.level terisi → harus cocok dengan salah satu level siswa (di kelas manapun)
     */
    public static function filterProgramsVisible(Builder $query, User $student): Builder
    {
        $tbl        = $query->getModel()->getTable();
        $classIds   = self::classroomIdsFor($student);
        $flatLevels = self::flatLevelsFor($student);

        // Tenant lock (jika ada kolom)
        if (self::hasCol($tbl, 'tenant_id')) {
            $query->where("$tbl.tenant_id", $student->tenant_id);
        }

        return $query->where(function (Builder $q) use ($tbl, $classIds, $flatLevels) {
            // Program umum
            $q->whereNull("$tbl.classroom_id");

            // Program pada classroom membership
            if (!empty($classIds)) {
                $q->orWhere(function (Builder $qq) use ($tbl, $classIds, $flatLevels) {
                    $qq->whereIn("$tbl.classroom_id", $classIds);

                    // Jika ada kolom level → batasi dengan level siswa.
                    if (self::hasCol($tbl, 'level')) {
                        $qq->where(function (Builder $w) use ($tbl, $flatLevels) {
                            $w->whereNull("$tbl.level");
                            if (!empty($flatLevels)) {
                                $w->orWhereIn("$tbl.level", $flatLevels);
                            }
                        });
                    }
                });
            }
        });
    }

    /**
     * Filter query Material untuk STUDENT.
     * - Join/whereHas ke program untuk classroom_id
     * - Level efektif: material.level || program.level
     */
    public static function filterMaterialsVisible(Builder $query, User $student): Builder
    {
        $tbl        = $query->getModel()->getTable();
        $classIds   = self::classroomIdsFor($student);
        $flatLevels = self::flatLevelsFor($student);

        // Tenant lock (jika ada)
        if (self::hasCol($tbl, 'tenant_id')) {
            $query->where("$tbl.tenant_id", $student->tenant_id);
        }

        // Material tanpa relasi program akan dianggap umum (jika kolom program_id tidak ada/NULL)
        $hasProgramId = self::hasCol($tbl, 'program_id');

        if (!$hasProgramId) {
            // Hanya terapkan level jika material memiliki kolom level — bila ada.
            if (self::hasCol($tbl, 'level') && !empty($flatLevels)) {
                $query->where(function (Builder $w) use ($tbl, $flatLevels) {
                    $w->whereNull("$tbl.level")->orWhereIn("$tbl.level", $flatLevels);
                });
            }
            return $query;
        }

        // Ada program_id → batasi via program (classroom & level program bila perlu)
        return $query
            ->where(function (Builder $w) use ($tbl) {
                // material umum (program_id NULL) → bebas
                $w->whereNull("$tbl.program_id");
                // material milik program → difilter di blok di bawah
                $w->orWhereNotNull("$tbl.program_id");
            })
            ->where(function (Builder $w) use ($classIds, $flatLevels) {
                // via whereExists ke programs
                $w->whereExists(function ($sub) use ($classIds, $flatLevels) {
                    $progTbl = 'programs';
                    $hasPrograms = LevelGate::hasTable($progTbl);
                    if (!$hasPrograms) {
                        // jika tidak ada tabel programs, lewati filter via program
                        $sub->select(DB::raw(1))->whereRaw('1=1');
                        return;
                    }

                    $sub->from($progTbl)
                        ->whereColumn("$progTbl.id", 'materials.program_id');

                    // Tenant lock jika kolom ada
                    if (LevelGate::hasCol($progTbl, 'tenant_id') && Auth::check()) {
                        $sub->where("$progTbl.tenant_id", Auth::user()->tenant_id);
                    }

                    // Program umum atau classroom membership
                    $sub->where(function (Builder $qq) use ($progTbl, $classIds) {
                        $qq->whereNull("$progTbl.classroom_id");
                        if (!empty($classIds)) {
                            $qq->orWhereIn("$progTbl.classroom_id", $classIds);
                        }
                    });

                    // Level gating:
                    // - jika material.level ada → harus null atau termasuk level siswa
                    // - jika material.level null & program.level ada → harus null atau termasuk level siswa
                    if (!empty($flatLevels)) {
                        $sub->where(function (Builder $lv) use ($flatLevels, $progTbl) {
                            // material.level check
                            if (LevelGate::hasCol('materials', 'level')) {
                                $lv->whereNull('materials.level')
                                   ->orWhereIn('materials.level', $flatLevels);
                            } else {
                                // tidak ada kolom material.level → cek program.level saja
                                $lv->whereRaw('1=1');
                            }

                            // bila material.level NULL, cek program.level
                            if (LevelGate::hasCol($progTbl, 'level')) {
                                $lv->orWhere(function (Builder $lp) use ($flatLevels, $progTbl) {
                                    $lp->whereNull('materials.level') // ikut program level
                                       ->where(function (Builder $pp) use ($flatLevels, $progTbl) {
                                           $pp->whereNull("$progTbl.level")
                                              ->orWhereIn("$progTbl.level", $flatLevels);
                                       });
                                });
                            }
                        });
                    }
                });
            });
    }

    /**
     * Filter query Assignment untuk STUDENT.
     * - Sama dengan material: ikuti program (classroom) + level efektif.
     */
    public static function filterAssignmentsVisible(Builder $query, User $student): Builder
    {
        $tbl        = $query->getModel()->getTable(); // 'assignments'
        $classIds   = self::classroomIdsFor($student);
        $flatLevels = self::flatLevelsFor($student);

        // Tenant lock
        if (self::hasCol($tbl, 'tenant_id')) {
            $query->where("$tbl.tenant_id", $student->tenant_id);
        }

        $hasProgramId = self::hasCol($tbl, 'program_id');

        if (!$hasProgramId) {
            if (self::hasCol($tbl, 'level') && !empty($flatLevels)) {
                $query->where(function (Builder $w) use ($tbl, $flatLevels) {
                    $w->whereNull("$tbl.level")->orWhereIn("$tbl.level", $flatLevels);
                });
            }
            return $query;
        }

        return $query
            ->where(function (Builder $w) use ($tbl) {
                $w->whereNull("$tbl.program_id")->orWhereNotNull("$tbl.program_id");
            })
            ->where(function (Builder $w) use ($classIds, $flatLevels) {
                $w->whereExists(function ($sub) use ($classIds, $flatLevels) {
                    $progTbl = 'programs';
                    if (!LevelGate::hasTable($progTbl)) {
                        $sub->select(DB::raw(1))->whereRaw('1=1');
                        return;
                    }

                    $sub->from($progTbl)
                        ->whereColumn("$progTbl.id", 'assignments.program_id');

                    if (LevelGate::hasCol($progTbl, 'tenant_id') && Auth::check()) {
                        $sub->where("$progTbl.tenant_id", Auth::user()->tenant_id);
                    }

                    // Program umum atau classroom membership
                    $sub->where(function (Builder $qq) use ($progTbl, $classIds) {
                        $qq->whereNull("$progTbl.classroom_id");
                        if (!empty($classIds)) {
                            $qq->orWhereIn("$progTbl.classroom_id", $classIds);
                        }
                    });

                    // Level gating (assignment.level || program.level)
                    if (!empty($flatLevels)) {
                        $sub->where(function (Builder $lv) use ($flatLevels, $progTbl) {
                            if (LevelGate::hasCol('assignments', 'level')) {
                                $lv->whereNull('assignments.level')
                                   ->orWhereIn('assignments.level', $flatLevels);
                            } else {
                                $lv->whereRaw('1=1');
                            }

                            if (LevelGate::hasCol($progTbl, 'level')) {
                                $lv->orWhere(function (Builder $lp) use ($flatLevels, $progTbl) {
                                    $lp->whereNull('assignments.level')
                                       ->where(function (Builder $pp) use ($flatLevels, $progTbl) {
                                           $pp->whereNull("$progTbl.level")
                                              ->orWhereIn("$progTbl.level", $flatLevels);
                                       });
                                });
                            }
                        });
                    }
                });
            });
    }

    /**
     * OPTIONAL: Filter query Schedule untuk STUDENT.
     * - Jadwal diasosiasikan ke program → ikuti aturan program/classroom.
     */
    public static function filterSchedulesVisible(Builder $query, User $student): Builder
    {
        $tbl      = $query->getModel()->getTable(); // 'schedules'
        $classIds = self::classroomIdsFor($student);

        if (self::hasCol($tbl, 'tenant_id')) {
            $query->where("$tbl.tenant_id", $student->tenant_id);
        }

        // Jika ada kolom program_id, batasi via program (classroom membership),
        // jadwal tanpa program_id dianggap umum.
        if (self::hasCol($tbl, 'program_id')) {
            $query->where(function (Builder $w) use ($tbl) {
                $w->whereNull("$tbl.program_id")->orWhereNotNull("$tbl.program_id");
            })->where(function (Builder $w) use ($classIds) {
                $w->whereExists(function ($sub) use ($classIds) {
                    $progTbl = 'programs';
                    if (!LevelGate::hasTable($progTbl)) {
                        $sub->select(DB::raw(1))->whereRaw('1=1');
                        return;
                    }

                    $sub->from($progTbl)
                        ->whereColumn("$progTbl.id", 'schedules.program_id');

                    if (LevelGate::hasCol($progTbl, 'tenant_id') && Auth::check()) {
                        $sub->where("$progTbl.tenant_id", Auth::user()->tenant_id);
                    }

                    $sub->where(function (Builder $qq) use ($progTbl, $classIds) {
                        $qq->whereNull("$progTbl.classroom_id");
                        if (!empty($classIds)) {
                            $qq->orWhereIn("$progTbl.classroom_id", $classIds);
                        }
                    });
                });
            });
        }

        return $query;
    }

    // ---------------------------------------------------------------------
    //  Single-model checker (untuk policy/use-at-will)
    // ---------------------------------------------------------------------
    /**
     * Cek cepat apakah MODEL tertentu boleh dilihat siswa berdasarkan classroom & level.
     * - $model bisa Program/Material/Assignment.
     * - Asumsi: tenant sudah dipastikan sama di tempat lain (middleware/policy).
     */
    public static function canSeeModel(User $student, Model $model): bool
    {
        // Program
        if (property_exists($model, 'table') && $model->getTable() === 'programs') {
            $classroomId = (int) ($model->classroom_id ?? 0);
            if ($classroomId === 0) return true; // umum

            $classIds = self::classroomIdsFor($student);
            if (!in_array($classroomId, $classIds, true)) return false;

            $progLevel = self::effectiveLevelOf($model) ?? ($model->level ?? null);
            if (!$progLevel) return true;

            // bandingkan dengan level siswa (di kelas manapun)
            $flat = self::flatLevelsFor($student);
            return in_array(strtolower($progLevel), $flat, true);
        }

        // Material / Assignment
        $effective = self::effectiveLevelOf($model); // NULL = bebas
        // Ambil program_id kalau ada
        $programId = null;
        try {
            if (array_key_exists('program_id', $model->getAttributes())) {
                $programId = $model->getAttribute('program_id');
            }
        } catch (\Throwable $e) { /* ignore */ }

        // Jika tidak ada program_id, anggap umum (gating hanya oleh level material, bila ada)
        if (!$programId) {
            return true;
        }

        // Ambil classroom program
        $classroomId = null;
        if (self::hasTable('programs')) {
            $p = DB::table('programs')->where('id', $programId)->first();
            if (!$p) return false;
            $classroomId = $p->classroom_id ?? null;

            // program umum → hanya cek level efektif
            if (!$classroomId) {
                return true; // (effective level null/any dianggap bebas)
            }

            // Pastikan membership
            $classIds = self::classroomIdsFor($student);
            if (!in_array((int) $classroomId, $classIds, true)) return false;

            // Cek level efektif vs level siswa (flat, cross-class)
            if (!$effective) return true;
            $flat = self::flatLevelsFor($student);
            return in_array(strtolower($effective), $flat, true);
        }

        // Jika tidak ada tabel programs → tidak bisa memastikan; longgarkan
        return true;
    }
}
