<?php

namespace App\Models;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, BelongsToMany};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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

    protected static function booted(): void
    {
        static::creating(function (Mission $m) {
            if (is_null($m->tenant_id) && Auth::check()) {
                $m->tenant_id = Auth::user()->tenant_id;
            }
        });
    }

    // ====================== RELATIONS ======================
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

    // ====================== SCOPES ======================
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
        $q->where("$tbl.scope_type", $type);
        if ($type !== self::SCOPE_GLOBAL && !is_null($id)) {
            $q->where("$tbl.scope_id", $id);
        }
        return $q;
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
        if (!$user->isStudent()) {
            return $q;
        }

        // =========== Student path ===========
        $classroomIds = [];
        if (Schema::hasTable('classroom_user')) {
            $c = DB::table('classroom_user')->where('user_id', $user->id);
            if (Schema::hasColumn('classroom_user','tenant_id')) {
                $c->where('tenant_id', $user->tenant_id);
            }
            $classroomIds = $c->pluck('classroom_id')->all();
        }

        return $q->where(function ($w) use ($tbl, $classroomIds, $user) {
            // GLOBAL
            $w->where("$tbl.scope_type", self::SCOPE_GLOBAL);

            // CLASSROOM membership
            if (!empty($classroomIds)) {
                $w->orWhere(function ($w2) use ($tbl, $classroomIds) {
                    $w2->where("$tbl.scope_type", self::SCOPE_CLASSROOM)
                       ->whereIn("$tbl.scope_id", $classroomIds);
                });
            }

            // PROGRAM visibleTo
            $w->orWhere(function ($w3) use ($tbl, $user) {
                // join via whereExists ke programs.id = scope_id dan Program::visibleTo($user)
                $w3->where("$tbl.scope_type", self::SCOPE_PROGRAM)
                   ->whereExists(function ($sub) use ($user, $tbl) {
                       $progTbl = (new Program)->getTable();
                       $sub->from($progTbl)
                           ->whereColumn("$progTbl.id", "$tbl.scope_id")
                           ->where("$progTbl.tenant_id", $user->tenant_id);

                       // Warisi aturan visibleTo: program umum atau classroom membership
                       $sub->where(function ($qq) use ($progTbl, $user) {
                           // program umum
                           $qq->whereNull("$progTbl.classroom_id");

                           // program pada classroom membership siswa
                           if (Schema::hasTable('classroom_user')) {
                               $qq->orWhereIn("$progTbl.classroom_id", function ($c2) use ($user) {
                                   $cu = DB::table('classroom_user')->where('user_id', $user->id);
                                   if (Schema::hasColumn('classroom_user', 'tenant_id')) {
                                       $cu->where('tenant_id', $user->tenant_id);
                                   }
                                   return $cu->select('classroom_id');
                               });
                           }
                       });
                   });
            });
        });
    }

    // ====================== HELPERS ======================
    /**
     * Ambil atau buat progress untuk user. Status default: in_progress.
     */
    public function startOrGetProgress(User $user): UserMissionProgress
    {
        /** @var UserMissionProgress $progress */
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
        return strtolower((string) $level) !== strtolower((string) $this->promotion_level);
        // catatan: biasa misi promosi ditampilkan untuk level sebelum promotion_level
        // logika final bisa disesuaikan di evaluator/policy.
    }
}
