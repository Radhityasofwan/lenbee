<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Program extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'user_id',
        'classroom_id',   // NEW (nullable, aman jika belum dimigrasi)
        'title',
        'description',
        'cover_art',
        'difficulty',
        'level',          // NEW: basic|intermediate|advance|null (nullable)
        'is_active',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'is_active'  => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Program $program) {
            if ($user = Auth::user()) {
                $program->tenant_id ??= $user->tenant_id;
                $program->user_id   ??= $user->id;
            }
            // Back-compat: beberapa tempat mungkin masih pakai "name"
            if (!$program->title && isset($program->attributes['name'])) {
                $program->title = $program->attributes['name'];
            }
        });
    }

    // ------------------------
    // Accessors (back-compat)
    // ------------------------
    public function getNameAttribute(): ?string
    {
        $a = $this->attributes ?? [];
        return $a['name'] ?? $a['title'] ?? $a['program_name'] ?? null;
    }

    public function getCreatedByAttribute(): ?int
    {
        $a = $this->attributes ?? [];
        return $a['created_by'] ?? $a['user_id'] ?? null;
    }

    // ------------------------
    // Scopes
    // ------------------------
    public function scopeForTenant($query, int $tenantId)
    {
        return $query->where('tenant_id', $tenantId);
    }

    public function scopeCreatedBy($query, int $userId)
    {
        return $query->where(function ($q) use ($userId) {
            $q->where('user_id', $userId)
              ->orWhere('created_by', $userId);
        });
    }

    /**
     * Filter program yang visible untuk $user:
     * - Selalu batasi tenant.
     * - Student: hanya program dgn classroom yang dia ikuti (jika skema classroom sudah ada),
     *            + program tanpa classroom (umum). Level dibiarkan longgar (nullable).
     * - Owner/Teacher: semua program di tenant.
     * Aman walau tabel/relasi classroom belum ada.
     */
    public function scopeVisibleTo($query, User $user)
    {
        $query->where($this->getTable().'.tenant_id', $user->tenant_id);

        if ($user->isStudent()) {
            // Kumpulkan classroom_id yang diikuti siswa
            $classroomIds = [];
            if (method_exists($user, 'classrooms')) {
                try { $classroomIds = $user->classrooms()->pluck('classrooms.id')->all(); } catch (\Throwable) { $classroomIds = []; }
            } elseif (\App\Support\SchemaCache::hasTable('classroom_user')) {
                try {
                    $q = DB::table('classroom_user')->where('user_id', $user->id);
                    if (\App\Support\SchemaCache::hasColumn('classroom_user','tenant_id')) $q->where('tenant_id', $user->tenant_id);
                    $classroomIds = $q->pluck('classroom_id')->all();
                } catch (\Throwable) { $classroomIds = []; }
            }

            $query->where(function ($q) use ($classroomIds) {
                $q->whereNull($this->getTable().'.classroom_id');
                if (!empty($classroomIds)) $q->orWhereIn($this->getTable().'.classroom_id', $classroomIds);
            });

            // LEVEL GATING: only show programs at or below student's level
            $levelOrder = ['basic' => 0, 'intermediate' => 1, 'advance' => 2];
            $studentLevels = [];
            if (\App\Support\SchemaCache::hasTable('classroom_user') && \App\Support\SchemaCache::hasColumn('classroom_user', 'level')) {
                $studentLevels = DB::table('classroom_user')
                    ->where('user_id', $user->id)->whereNotNull('level')->where('level', '!=', '')
                    ->pluck('level', 'classroom_id')->all();
            }
            if (empty($studentLevels)) {
                $query->where(function ($q) {
                    $q->whereNull($this->getTable().'.level')->orWhere($this->getTable().'.level', 'basic');
                });
            } else {
                $query->where(function ($q) use ($levelOrder, $studentLevels, $classroomIds) {
                    $q->whereNull($this->getTable().'.classroom_id')
                      ->where(function ($qq) { $qq->whereNull($this->getTable().'.level')->orWhere($this->getTable().'.level', 'basic'); });
                    foreach ($studentLevels as $cid => $lvl) {
                        if (!in_array((int)$cid, $classroomIds)) continue;
                        $maxIdx = $levelOrder[$lvl] ?? 0;
                        $allowed = array_keys(array_filter($levelOrder, fn($i) => $i <= $maxIdx));
                        $q->orWhere(function ($qq) use ($cid, $allowed) {
                            $qq->where($this->getTable().'.classroom_id', (int)$cid)
                               ->where(function ($qqq) use ($allowed) {
                                   $qqq->whereNull($this->getTable().'.level')->orWhereIn($this->getTable().'.level', $allowed);
                               });
                        });
                    }
                });
            }
        }

        return $query;
    }

    /**
     * Filter programs accessible by student level.
     * Student's level from classroom_user pivot determines which program levels are unlocked.
     * Level order: basic(0) → intermediate(1) → advance(2)
     */
    public function scopeAccessibleTo($query, User $user)
    {
        if (!$user->isStudent()) return $query;

        $levelOrder = ['basic' => 0, 'intermediate' => 1, 'advance' => 2];

        // Get student's level from classroom_user pivot
        $studentLevels = [];
        if (\App\Support\SchemaCache::hasTable('classroom_user') && \App\Support\SchemaCache::hasColumn('classroom_user', 'level')) {
            $studentLevels = DB::table('classroom_user')
                ->where('user_id', $user->id)
                ->whereNotNull('level')
                ->where('level', '!=', '')
                ->pluck('level', 'classroom_id')
                ->all();
        }

        if (empty($studentLevels)) {
            // No level set — default to basic access only
            return $query->where(function ($q) {
                $q->whereNull($this->getTable().'.level')
                  ->orWhere($this->getTable().'.level', 'basic');
            });
        }

        // For each classroom, determine max accessible level
        $maxLevelPerClassroom = [];
        foreach ($studentLevels as $classroomId => $level) {
            $maxLevelPerClassroom[(int)$classroomId] = $levelOrder[$level] ?? 0;
        }

        return $query->where(function ($q) use ($levelOrder, $maxLevelPerClassroom) {
            // Programs with no classroom (global) — accessible at basic only
            $q->whereNull($this->getTable().'.classroom_id')
              ->where(function ($qq) {
                  $qq->whereNull($this->getTable().'.level')
                     ->orWhere($this->getTable().'.level', 'basic');
              });

            // Per-classroom level filtering
            foreach ($maxLevelPerClassroom as $classroomId => $maxIdx) {
                $allowedLevels = [];
                foreach ($levelOrder as $lvl => $idx) {
                    if ($idx <= $maxIdx) $allowedLevels[] = $lvl;
                }
                $q->orWhere(function ($qq) use ($classroomId, $allowedLevels) {
                    $qq->where($this->getTable().'.classroom_id', $classroomId)
                       ->where(function ($qqq) use ($allowedLevels) {
                           $qqq->whereNull($this->getTable().'.level')
                               ->orWhereIn($this->getTable().'.level', $allowedLevels);
                       });
                });
            }
        });
    }

    /**
     * Check if a specific program is unlocked for the student based on level.
     */
    public function isUnlockedFor(User $user): bool
    {
        if (!$user->isStudent()) return true;
        if (empty($this->level)) return true;

        $levelOrder = ['basic' => 0, 'intermediate' => 1, 'advance' => 2];
        $programLevel = $levelOrder[strtolower($this->level)] ?? 0;

        // No classroom → unlocked for basic
        if (empty($this->classroom_id)) return $programLevel <= 0;

        // Get student level in this classroom
        $studentLevel = 'basic';
        if (\App\Support\SchemaCache::hasTable('classroom_user') && \App\Support\SchemaCache::hasColumn('classroom_user', 'level')) {
            $sl = DB::table('classroom_user')
                ->where('user_id', $user->id)
                ->where('classroom_id', $this->classroom_id)
                ->value('level');
            if ($sl) $studentLevel = $sl;
        }

        $studentIdx = $levelOrder[$studentLevel] ?? 0;
        return $programLevel <= $studentIdx;
    }

    // ------------------------
    // Relationships
    // ------------------------
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    /** gunakan string agar aman jika class Classroom belum dibuat */
    public function classroom(): BelongsTo
    {
        return $this->belongsTo('App\Models\Classroom', 'classroom_id');
    }

    /** Creator/owner program */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function materials(): HasMany
    {
        return $this->hasMany(Material::class, 'program_id')->orderBy('order')->orderBy('id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class, 'program_id');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'program_id');
    }

    public function scores(): HasMany
    {
        return $this->hasMany(Score::class, 'program_id');
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class, 'program_id');
    }

    /**
     * Enrollments (pivot program_user).
     * Alias "students" dipakai oleh controller.
     */
    public function enrollments(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'program_user', 'program_id', 'user_id')
            ->withTimestamps();
    }

    public function students(): BelongsToMany { return $this->enrollments(); }
    public function participants(): BelongsToMany { return $this->enrollments(); }

    // ------------------------
    // Computed Metrics
    // ------------------------
    public function getTotalMaterialsAttribute(): int
    {
        return $this->materials()->count();
    }

    public function getTotalAssignmentsAttribute(): int
    {
        return $this->assignments()->count();
    }

    public function getAverageScoreAttribute(): float
    {
        return (float) ($this->scores()->avg('score') ?? 0);
    }

    // ------------------------
    // Progress helpers
    // ------------------------
    public function isCompletedByStudent(User $student): bool
    {
        $totalAssignments = $this->total_assignments;
        $completedAssignments = $this->assignments()
            ->whereHas('submissions', fn ($q) => $q
                ->where('student_id', $student->id)
                ->whereIn('status', ['submitted', 'completed', 'graded']))
            ->count();

        return $totalAssignments > 0 && $completedAssignments >= $totalAssignments;
    }

    public function getCompletionPercentage(User $student): float
    {
        $totalItems = $this->total_materials + $this->total_assignments;
        if ($totalItems === 0) return 0.0;

        $completedAssignments = $this->assignments()
            ->whereHas('submissions', fn ($q) => $q
                ->where('student_id', $student->id)
                ->whereIn('status', ['submitted', 'completed', 'graded']))
            ->count();

        // TODO: ganti $viewedMaterials dengan tracking real jika tersedia
        $viewedMaterials = $this->total_materials;

        return (($viewedMaterials + $completedAssignments) / $totalItems) * 100.0;
    }
}
