<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Classroom extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'name',
        'homeroom_teacher_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ===================== RELATIONS =====================

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function homeroomTeacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'homeroom_teacher_id');
    }

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class);
    }

    /**
     * Semua anggota kelas (guru/siswa) via pivot classroom_user.
     * Pivot menyertakan role_in_class dan level.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'classroom_user', 'classroom_id', 'user_id')
            ->withPivot(['role_in_class', 'level'])
            ->withTimestamps();
    }

    /**
     * Hanya guru yang terdaftar di pivot (role_in_class = 'teacher') dan
     * role user = teacher (di tabel users).
     */
    public function teachers(): BelongsToMany
    {
        return $this->users()
            ->where('users.role', 'teacher')
            ->wherePivot('role_in_class', 'teacher');
    }

    /**
     * Hanya siswa yang terdaftar di pivot (role_in_class = 'student') dan
     * role user = student (di tabel users).
     */
    public function students(): BelongsToMany
    {
        return $this->users()
            ->where('users.role', 'student')
            ->wherePivot('role_in_class', 'student');
    }

    /**
     * Asisten pengajar = semua guru di pivot SELAIN wali kelas.
     * (opsional, berguna untuk tampilan daftar pengajar non-homeroom)
     */
    public function assistants(): BelongsToMany
    {
        return $this->teachers()
            ->when($this->homeroom_teacher_id, function ($q) {
                $q->where('users.id', '<>', $this->homeroom_teacher_id);
            });
    }
}
