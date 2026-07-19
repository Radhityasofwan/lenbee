<?php

namespace App\Models;

use App\Enums\Role;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Route;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

use App\Models\Schedule;
use App\Models\Program;
use App\Models\Score;
use App\Models\Comment;
use App\Models\AssignmentSubmission;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\Invoice;
use App\Models\Transaction;
use App\Models\Certificate;
use App\Models\ActivityLog;
use App\Models\Classroom;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'tenant_id', 'parent_id', 'name', 'email', 'whatsapp', 'password', 'role', 'avatar_path',
    ];

    protected $hidden = [ 'password', 'remember_token' ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'role' => Role::class,
    ];

    protected static function booted(): void
    {
        if (auth()->check() && !auth()->user()->isSystemAdmin()) {
            static::addGlobalScope('tenant', function (Builder $builder) {
                $builder->where('tenant_id', auth()->user()->tenant_id);
            });
        }
    }

    // ================= RELATIONS =================

    public function getAvatarUrlAttribute(): string
    {
        $raw = $this->avatar_path;

        if ($raw) {
            if (preg_match('/^https?:\/\//i', $raw) || str_starts_with($raw, 'data:image/')) {
                return $raw;
            }

            $path = ltrim($raw, '/');
            if (preg_match('/^storage\//i', $path)) {
                $path = preg_replace('/^storage\//i', '', $path);
            }

            if (Storage::disk('public')->exists($path)) {
                if (Route::has('media.public')) {
                    return route('media.public', ['path' => $path]);
                }
                return Storage::disk('public')->url($path);
            }

            if (file_exists(public_path($path))) {
                return asset($path);
            }
        }

        $name = urlencode($this->name ?: 'User');
        return "https://ui-avatars.com/api/?name={$name}&background=0ea5e9&color=ffffff";
    }

    public function tenant(): BelongsTo { return $this->belongsTo(Tenant::class)->withDefault(['name'=>'System', 'domain'=>'system.local', 'database_name'=>'system']); }
    public function parent(): BelongsTo { return $this->belongsTo(User::class, 'parent_id'); }
    public function children(): HasMany { return $this->hasMany(User::class, 'parent_id'); }

    public function createdPrograms(): HasMany { return $this->hasMany(Program::class, 'user_id'); }
    public function enrolledPrograms(): BelongsToMany
    { return $this->belongsToMany(Program::class, 'program_user', 'user_id', 'program_id'); }

    public function scores(): HasMany { return $this->hasMany(Score::class, 'student_id'); }
    public function comments(): HasMany { return $this->hasMany(Comment::class); }
    public function assignmentSubmissions(): HasMany { return $this->hasMany(AssignmentSubmission::class, 'student_id'); }
    public function schedulesAsTeacher(): HasMany { return $this->hasMany(Schedule::class, 'teacher_id'); }

    // relasi pivot ke schedules via attendances (+status di pivot)
    public function schedulesAsStudent(): BelongsToMany
    {
        return $this->belongsToMany(Schedule::class, 'attendances', 'student_id', 'schedule_id')
            ->withPivot('status', 'recorded_at')
            ->withTimestamps();
    }

    public function attendances(): HasMany { return $this->hasMany(Attendance::class, 'student_id'); }
    public function invoices(): HasMany { return $this->hasMany(Invoice::class); }
    public function transactions(): HasMany { return $this->hasMany(Transaction::class); }
    public function certificates(): HasMany { return $this->hasMany(Certificate::class, 'student_id'); }
    public function activityLogs(): HasMany { return $this->hasMany(ActivityLog::class); }
    public function assignmentsAsStudent(): BelongsToMany
    { return $this->belongsToMany(Assignment::class, 'assignment_user', 'user_id', 'assignment_id'); }
    public function assignmentsAsTeacher(): HasMany { return $this->hasMany(Assignment::class, 'teacher_id'); }

    // NEW: Classroom relations
    public function homeroomClassrooms(): HasMany // Guru sebagai wali kelas
    { return $this->hasMany(Classroom::class, 'homeroom_teacher_id'); }

    public function classrooms(): BelongsToMany // Guru/Siswa sebagai anggota kelas
    {
        return $this->belongsToMany(Classroom::class, 'classroom_user', 'user_id', 'classroom_id')
            ->withPivot('role_in_class')->withTimestamps();
    }

    // ================= ROLE HELPERS =================
    public function isSystemAdmin(): bool { return $this->role === Role::SYSTEM_ADMIN; }
    public function isAdmin(): bool { return $this->role === Role::ADMIN; }
    public function isOwner(): bool
    {
        return in_array($this->role, [Role::OWNER, Role::ADMIN], true);
    }
    public function isTeacher(): bool { return $this->role === Role::TEACHER; }
    public function isStudent(): bool { return $this->role === Role::STUDENT; }
    public function isParent(): bool { return $this->role === Role::PARENT; }

    public function getDashboardRoute(): string
    {
        return match ($this->role) {
            Role::SYSTEM_ADMIN => '/admin/dashboard',
            Role::ADMIN => '/owner/dashboard',
            Role::OWNER => '/owner/dashboard',
            Role::TEACHER => '/teacher/dashboard',
            Role::STUDENT => '/student/dashboard',
            Role::PARENT => '/parent/dashboard',
            default => '/dashboard',
        };
    }

    // ===== Helper untuk Student UI =====
    /** Daftar schedule_id yang sudah dibooking (status != cancelled). */
    public function bookedScheduleIds(): array
    {
        return $this->attendances()
            ->notCancelled()
            ->pluck('schedule_id')
            ->all();
    }
}
