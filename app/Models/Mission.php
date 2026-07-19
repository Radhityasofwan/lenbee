<?php

namespace App\Models;

use App\Models\Tenant;
use App\Models\User;
use App\Models\Program;
use App\Models\MissionCriteria;
use App\Models\MissionReward;
use App\Models\UserMissionProgress;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, BelongsToMany};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Arr;

/**
 * Mission Model (Final)
 * ---------------------------------------------------------
 * - Mendukung scope global|classroom|program
 * - Template cloning: createFromTemplate($key, $overrides, $scopeType, $scopeId)
 * - Tetap kompatibel dengan MissionEvaluator
 */
class Mission extends Model
{
    use HasFactory;

    public const SCOPE_PROGRAM   = 'program';
    public const SCOPE_CLASSROOM = 'classroom';
    public const SCOPE_GLOBAL    = 'global';

    public const LEVELS = ['basic','intermediate','advance'];

    protected $fillable = [
        'tenant_id',
        'name',
        'description',
        'scope_type',      // program|classroom|global
        'scope_id',        // nullable saat scope=global
        'promotion_level', // basic|intermediate|advance (target promosi)
        'is_active',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /* =========================================================
     |                       BOOT HOOKS
     ==========================================================*/
    protected static function booted(): void
    {
        static::creating(function (Mission $m) {
            // Isi tenant_id default dari user login
            if (is_null($m->tenant_id) && Auth::check()) {
                $m->tenant_id = Auth::user()->tenant_id;
            }
            $m->normalizeScopeAndLevel();
            if (is_null($m->is_active)) {
                $m->is_active = true;
            }
        });

        static::updating(function (Mission $m) {
            $m->normalizeScopeAndLevel();
        });
    }

    /**
     * Normalisasi scope_type & promotion_level agar konsisten.
     */
    protected function normalizeScopeAndLevel(): void
    {
        // scope_type: lowercase + validasi ringkas
        if (!empty($this->scope_type)) {
            $this->scope_type = strtolower((string) $this->scope_type);
            if (!in_array($this->scope_type, [
                self::SCOPE_GLOBAL, self::SCOPE_CLASSROOM, self::SCOPE_PROGRAM
            ], true)) {
                $this->scope_type = self::SCOPE_GLOBAL;
            }
        } else {
            $this->scope_type = self::SCOPE_GLOBAL;
        }

        // GLOBAL → scope_id harus null
        if ($this->scope_type === self::SCOPE_GLOBAL) {
            $this->scope_id = null;
        }

        // promotion_level: lowercase + validasi daftar
        if (!empty($this->promotion_level)) {
            $pl = strtolower((string) $this->promotion_level);
            $this->promotion_level = in_array($pl, self::LEVELS, true) ? $pl : null;
        }
    }

    /* =========================================================
     |                       RELATIONS
     ==========================================================*/
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function criteria(): HasMany
    {
        return $this->hasMany(MissionCriteria::class);
    }

    public function rewards(): HasMany
    {
        return $this->hasMany(MissionReward::class);
    }

    public function progresses(): HasMany
    {
        return $this->hasMany(UserMissionProgress::class, 'mission_id');
    }

    // Opsional helper relasi spesifik (aktif hanya jika scope_type sesuai)
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'scope_id');
    }

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class, 'scope_id');
    }

    /* =========================================================
     |                         SCOPES
     ==========================================================*/
    public function scopeForTenant($q, int $tenantId)
    {
        return $q->where($this->getTable().'.tenant_id', $tenantId);
    }

    public function scopeActive($q, bool $active = true)
    {
        return $q->where($this->getTable().'.is_active', $active);
    }

    public function scopeInScope($q, string $type, ?int $id = null)
    {
        $tbl = $this->getTable();
        $q->where("$tbl.scope_type", strtolower($type));
        if ($type !== self::SCOPE_GLOBAL && !is_null($id)) {
            $q->where("$tbl.scope_id", $id);
        }
        return $q;
    }

    public function scopeGlobal($q)
    {
        return $q->where($this->getTable().'.scope_type', self::SCOPE_GLOBAL);
    }

    public function scopeOfClassroom($q, int $classroomId)
    {
        $tbl = $this->getTable();
        return $q->where("$tbl.scope_type", self::SCOPE_CLASSROOM)
                 ->where("$tbl.scope_id", $classroomId);
    }

    public function scopeOfProgram($q, int $programId)
    {
        $tbl = $this->getTable();
        return $q->where("$tbl.scope_type", self::SCOPE_PROGRAM)
                 ->where("$tbl.scope_id", $programId);
    }

    public function scopeForPromotionLevel($q, string|array|null $levels)
    {
        if (empty($levels)) return $q;
        $levels = array_map(fn($v) => strtolower((string) $v), (array) $levels);
        return $q->whereIn($this->getTable().'.promotion_level', $levels);
    }

    /**
     * Mission yang terlihat untuk $user (default: hanya yang aktif).
     * - Tenant lock.
     * - GLOBAL → selalu terlihat.
     * - CLASSROOM → user harus anggota classroom_id = scope_id.
     * - PROGRAM → Program::visibleTo($user) dan program.id = scope_id.
     */
    public function scopeVisibleTo($q, User $user, bool $onlyActive = true)
    {
        $tbl = $this->getTable();

        $q->where("$tbl.tenant_id", $user->tenant_id);
        if ($onlyActive) {
            $q->where("$tbl.is_active", true);
        }

        // Non-student (system_admin/owner/teacher) bisa melihat semua mission di tenant
        if (method_exists($user, 'isStudent') && !$user->isStudent()) {
            return $q;
        }

        // =========== Student path ===========
        $classroomIds = [];
        if (\App\Support\SchemaCache::hasTable('classroom_user')) {
            $c = DB::table('classroom_user')->where('user_id', $user->id);
            if (\App\Support\SchemaCache::hasColumn('classroom_user','tenant_id')) {
                $c->where('tenant_id', $user->tenant_id);
            }
            $classroomIds = $c->pluck('classroom_id')->all();
        }

        // Get student's current level per classroom for level-based mission filtering
        $levelOrder = ['basic' => 0, 'intermediate' => 1, 'advance' => 2];
        $studentLevels = []; // [classroom_id => level_string]
        if (\App\Support\SchemaCache::hasTable('classroom_user') && \App\Support\SchemaCache::hasColumn('classroom_user', 'level')) {
            $rows = DB::table('classroom_user')
                ->where('user_id', $user->id)
                ->select('classroom_id', 'level')
                ->get();
            foreach ($rows as $row) {
                $lvl = $row->level ? strtolower($row->level) : 'basic';
                $studentLevels[(int)$row->classroom_id] = $lvl;
            }
        }
        // Default: student with no level set sees basic missions
        $defaultStudentLevel = 'basic';
        $studentMaxLevel = !empty($studentLevels)
            ? array_reduce($studentLevels, fn($max, $lvl) => ($levelOrder[$lvl] ?? 0) > ($levelOrder[$max] ?? 0) ? $lvl : $max, 'basic')
            : 'basic';

        return $q->where(function ($w) use ($tbl, $classroomIds, $user, $levelOrder, $studentLevels, $defaultStudentLevel, $studentMaxLevel) {
            // GLOBAL missions — visible based on student's max level
            $w->where(function ($g) use ($tbl, $levelOrder, $studentMaxLevel) {
                $g->where("$tbl.scope_type", self::SCOPE_GLOBAL);
                // Only show missions targeting student's current level (not above)
                $maxIdx = $levelOrder[$studentMaxLevel] ?? 0;
                $allowedLevels = array_keys(array_filter($levelOrder, fn($idx) => $idx <= $maxIdx));
                $g->where(function ($lv) use ($tbl, $allowedLevels) {
                    $lv->whereNull("$tbl.promotion_level")
                       ->orWhereIn("$tbl.promotion_level", $allowedLevels);
                });
            });

            // CLASSROOM missions — visible per classroom, level-matched
            if (!empty($classroomIds)) {
                $w->orWhere(function ($w2) use ($tbl, $classroomIds, $levelOrder, $studentLevels, $defaultStudentLevel) {
                    $w2->where("$tbl.scope_type", self::SCOPE_CLASSROOM)
                       ->whereIn("$tbl.scope_id", $classroomIds);

                    // Level filter: student at level X sees missions targeting X
                    // Build per-classroom OR conditions
                    $w2->where(function ($lv) use ($tbl, $classroomIds, $levelOrder, $studentLevels, $defaultStudentLevel) {
                        $first = true;
                        foreach ($classroomIds as $cid) {
                            $studentLvl = $studentLevels[(int)$cid] ?? $defaultStudentLevel;
                            $maxIdx = $levelOrder[$studentLvl] ?? 0;
                            $allowed = array_keys(array_filter($levelOrder, fn($idx) => $idx <= $maxIdx));
                            if ($first) {
                                $lv->where(function ($inner) use ($tbl, $cid, $allowed) {
                                    $inner->where("$tbl.scope_id", $cid)
                                          ->where(function ($l) use ($tbl, $allowed) {
                                              $l->whereNull("$tbl.promotion_level")
                                                ->orWhereIn("$tbl.promotion_level", $allowed);
                                          });
                                });
                                $first = false;
                            } else {
                                $lv->orWhere(function ($inner) use ($tbl, $cid, $allowed) {
                                    $inner->where("$tbl.scope_id", $cid)
                                          ->where(function ($l) use ($tbl, $allowed) {
                                              $l->whereNull("$tbl.promotion_level")
                                                ->orWhereIn("$tbl.promotion_level", $allowed);
                                          });
                                });
                            }
                        }
                    });
                });
            }

            // PROGRAM visibleTo
            $w->orWhere(function ($w3) use ($tbl, $user, $levelOrder, $studentLevels, $defaultStudentLevel) {
                $w3->where("$tbl.scope_type", self::SCOPE_PROGRAM)
                   ->whereExists(function ($sub) use ($user, $tbl) {
                       $progTbl = (new Program)->getTable();
                       $sub->from($progTbl)
                           ->whereColumn("$progTbl.id", "$tbl.scope_id")
                           ->where("$progTbl.tenant_id", $user->tenant_id);

                       $sub->where(function ($qq) use ($progTbl, $user) {
                           $qq->whereNull("$progTbl.classroom_id");
                           if (\App\Support\SchemaCache::hasTable('classroom_user')) {
                               $qq->orWhereIn("$progTbl.classroom_id", function ($sub) use ($user) {
                                   $sub->select('classroom_id')
                                       ->from('classroom_user')
                                       ->where('user_id', $user->id);
                                   if (\App\Support\SchemaCache::hasColumn('classroom_user', 'tenant_id')) {
                                       $sub->where('tenant_id', $user->tenant_id);
                                   }
                               });
                           }
                       });
                   });
            });
        });
    }

    /* =========================================================
     |                        HELPERS
     ==========================================================*/

    /**
     * Ambil atau buat progress untuk user. Status default: in_progress.
     */
    public function startOrGetProgress(User $user): UserMissionProgress
    {
        /** @var UserMissionProgress|null $progress */
        $progress = $this->progresses()->where('user_id', $user->id)->first();
        if (!$progress) {
            $progress = $this->progresses()->create([
                'user_id'       => $user->id,
                'status'        => UserMissionProgress::STATUS_IN_PROGRESS,
                'progress_json' => [],
            ]);
        }
        return $progress;
    }

    public function markCompletedFor(User $user): void
    {
        $this->progresses()->updateOrCreate(
            ['user_id' => $user->id],
            ['status' => UserMissionProgress::STATUS_COMPLETED, 'completed_at' => now()]
        );
    }

    /**
     * Compile criteria ke format siap evaluasi (array normal).
     */
    public function compiledCriteria(): array
    {
        return $this->criteria->map(function (MissionCriteria $c) {
            return [
                'id'     => $c->id,
                'type'   => strtolower($c->type),
                'config' => (array) $c->config_json,
            ];
        })->values()->all();
    }

    /**
     * Apakah mission berlaku untuk level tertentu (opsional guard ringan).
     * Jika promotion_level null → tidak membatasi.
     */
    public function appliesForLevel(?string $level): bool
    {
        if (!$this->promotion_level) return true;
        return strtolower((string) $level) === strtolower((string) $this->promotion_level);
    }

    public function isGlobal(): bool
    {
        return $this->scope_type === self::SCOPE_GLOBAL;
    }

    public function isClassroom(): bool
    {
        return $this->scope_type === self::SCOPE_CLASSROOM;
    }

    public function isProgram(): bool
    {
        return $this->scope_type === self::SCOPE_PROGRAM;
    }

    /* =========================================================
     |                 TEMPLATE CLONING (BARU)
     ==========================================================*/

    /**
     * Buat Mission beserta Criteria & Rewards dari template config.
     *
     * @param  string      $key        Key template di config('missions.templates')
     * @param  array       $overrides  Override ringan (name, description, promotion_level, is_active, criteria[i].config, rewards[i].config)
     * @param  string      $scopeType  global|classroom|program
     * @param  int|null    $scopeId    null untuk global
     * @return self
     *
     * @throws \InvalidArgumentException jika template tidak ditemukan
     */
    public static function createFromTemplate(string $key, array $overrides = [], string $scopeType = self::SCOPE_CLASSROOM, ?int $scopeId = null): self
    {
        $tpl = config("missions.templates.$key");
        if (!$tpl) {
            throw new \InvalidArgumentException("Mission template [$key] not found.");
        }

        return DB::transaction(function () use ($tpl, $overrides, $scopeType, $scopeId) {
                    // 1) Buat mission
        /** @var self $mission */
        $name = Arr::get($overrides, 'name');
        if (blank($name)) {
            $name = Arr::get($tpl, 'name');
        }
        if (blank($name)) {
            $name = 'Mission'; // fallback keras supaya tidak pernah NULL
        }

        $description = Arr::get($overrides, 'description');
        if ($description === null) {
            $description = Arr::get($tpl, 'description', '');
        }

        $promotionLevel = Arr::get($overrides, 'promotion_level');
        if ($promotionLevel === null) {
            $promotionLevel = Arr::get($tpl, 'promotion_level'); // boleh null
        }

        // is_active bisa datang sebagai bool/int/string
        $isActive = Arr::get($overrides, 'is_active');
        if ($isActive === null) {
            $isActive = Arr::get($tpl, 'defaults.is_active', true);
        } else {
            // Normalisasi string "true"/"false"/"0"/"1"
            if (is_string($isActive)) {
                $normalized = filter_var($isActive, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
                $isActive = $normalized !== null ? $normalized : $isActive;
            }
        }

        // firstOrCreate prevents duplicate missions for same scope
        $mission = self::firstOrCreate(
            [
                'name'       => (string) $name,
                'scope_type' => $scopeType,
                'scope_id'   => $scopeId,
            ],
            [
                'description'     => (string) $description,
                'promotion_level' => $promotionLevel,
                'is_active'       => (bool) $isActive,
            ]
        );

        // 2) Criteria
        $templateCriteria = (array) Arr::get($tpl, 'criteria', []);
        foreach ($templateCriteria as $idx => $c) {
            $type = strtolower((string) data_get($c, 'type', ''));
            if ($type === '') {
                continue;
            }

            $config = (array) data_get($c, 'config', []);
            $overrideCfg = data_get($overrides, "criteria.$idx.config");
            if (is_array($overrideCfg)) {
                // array_replace: override nilai existing dengan milik overrides
                $config = array_replace($config, $overrideCfg);
            }

            $mission->criteria()->create([
                'type'        => $type,
                'config_json' => $config, // asumsi cast JSON di model
            ]);
        }

        // 3) Rewards (opsional)
        $templateRewards = (array) Arr::get($tpl, 'rewards', []);
        foreach ($templateRewards as $idx => $r) {
            $type = strtolower((string) data_get($r, 'type', ''));
            if ($type === '') {
                continue;
            }

            $config = (array) data_get($r, 'config', []);
            $overrideCfg = data_get($overrides, "rewards.$idx.config");
            if (is_array($overrideCfg)) {
                $config = array_replace($config, $overrideCfg);
            }

            $mission->rewards()->create([
                'type'        => $type,
                'config_json' => $config, // asumsi cast JSON di model
            ]);
        }

        return $mission->fresh(['criteria', 'rewards']);
        });
    }
}
