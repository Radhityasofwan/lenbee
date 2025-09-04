<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use App\Models\Program;
use App\Models\User;
use App\Models\Attendance;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id', 'program_id', 'teacher_id', 'student_id',
        'title', 'description', 'start_time', 'end_time',
        'type', 'location', 'note',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time'   => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Schedule $schedule) {
            if (is_null($schedule->tenant_id) && Auth::check()) {
                $schedule->tenant_id = Auth::user()->tenant_id;
            }
        });
    }

    // RELATIONS
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'program_id');
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(\App\Models\Attendance::class);
    }

    public function getIsDoneAttribute(): bool
    {
        return $this->end_time ? $this->end_time->isPast() : now()->greaterThan($this->start_time);
    }

    // SCOPES
    public function scopeForTenant($query, int $tenantId)
    {
        return $query->where('tenant_id', $tenantId);
    }

    public function scopeForTeacher($query, int $teacherId)
    {
        return $query->where('teacher_id', $teacherId);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_time', '>=', now())->orderBy('start_time');
    }
}