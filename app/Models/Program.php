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
            // Kumpulkan classroom_id yang diikuti siswa, via relasi (jika ada) atau pivot mentah.
            $classroomIds = [];
            if (method_exists($user, 'classrooms')) {
                try {
                    $classroomIds = $user->classrooms()->pluck('classrooms.id')->all();
                } catch (\Throwable $e) { $classroomIds = []; }
            } elseif (Schema::hasTable('classroom_user')) {
                try {
                    $q = DB::table('classroom_user')->where('user_id', $user->id);
                    if (Schema::hasColumn('classroom_user','tenant_id')) {
                        $q->where('tenant_id', $user->tenant_id);
                    }
                    $classroomIds = $q->pluck('classroom_id')->all();
                } catch (\Throwable $e) { $classroomIds = []; }
            }

            $query->where(function ($q) use ($classroomIds) {
                // program umum (classroom_id null) SELALU terlihat
                $q->whereNull($this->getTable().'.classroom_id');
                // jika siswa punya membership, izinkan program kelasnya
                if (!empty($classroomIds)) {
                    $q->orWhereIn($this->getTable().'.classroom_id', $classroomIds);
                }
            });
        }

        return $query;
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
                ->where('status', 'graded'))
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
                ->whereIn('status', ['completed', 'graded']))
            ->count();

        // TODO: ganti $viewedMaterials dengan tracking real jika tersedia
        $viewedMaterials = $this->total_materials;

        return (($viewedMaterials + $completedAssignments) / $totalItems) * 100.0;
    }
}
