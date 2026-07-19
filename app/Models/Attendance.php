<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'schedule_id',
        'student_id',
        'status',
        'recorded_at',
    ];

    protected $casts = [
        'recorded_at' => 'datetime',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    // ===== Status constants =====
    public const STATUS_BOOKED    = 'booked';
    public const STATUS_PRESENT   = 'present';
    public const STATUS_ATTENDED  = 'attended';   // alias jika dipakai di tempat lain
    public const STATUS_ABSENT    = 'absent';
    public const STATUS_LATE      = 'late';
    public const STATUS_CANCELLED = 'cancelled';

    /** Status display names (UI). */
    public const STATUSES = [
        self::STATUS_BOOKED    => 'Booked',
        self::STATUS_PRESENT   => 'Hadir',
        self::STATUS_ABSENT    => 'Tidak Hadir',
        self::STATUS_LATE      => 'Terlambat',
        self::STATUS_CANCELLED => 'Dibatalkan',
    ];

    protected static function booted(): void
    {
        // Auto-isi tenant_id bila belum ada
        static::creating(function (Attendance $a) {
            if (empty($a->tenant_id) && Auth::check()) {
                $a->tenant_id = Auth::user()->tenant_id;
            }
        });
    }

    // ===== Scopes =====
    public function scopeNotCancelled(Builder $q): Builder
    {
        return $q->where('status', '<>', self::STATUS_CANCELLED);
    }

    public function scopeForStudent(Builder $q, int $studentId): Builder
    {
        return $q->where('student_id', $studentId);
    }

    public function scopeForSchedule(Builder $q, int $scheduleId): Builder
    {
        return $q->where('schedule_id', $scheduleId);
    }

    // ===== Relations =====
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // ===== Accessors/Helpers =====
    public function getStatusDisplayNameAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_BOOKED    => 'sky',
            self::STATUS_PRESENT,
            self::STATUS_ATTENDED  => 'green',
            self::STATUS_LATE      => 'amber',
            self::STATUS_ABSENT    => 'red',
            self::STATUS_CANCELLED => 'slate',
            default                => 'gray',
        };
    }

    public function getStatusIconAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_BOOKED    => 'bookmark',
            self::STATUS_PRESENT,
            self::STATUS_ATTENDED  => 'check-circle',
            self::STATUS_LATE      => 'clock',
            self::STATUS_ABSENT    => 'x-circle',
            self::STATUS_CANCELLED => 'minus-circle',
            default                => 'question-mark-circle',
        };
    }

    public function isBooked(): bool    { return $this->status === self::STATUS_BOOKED; }
    public function isPresent(): bool   { return in_array($this->status, [self::STATUS_PRESENT, self::STATUS_ATTENDED], true); }
    public function isAbsent(): bool    { return $this->status === self::STATUS_ABSENT; }
    public function isLate(): bool      { return $this->status === self::STATUS_LATE; }
    public function isCancelled(): bool { return $this->status === self::STATUS_CANCELLED; }

    // ===== Mutators =====
    public function markAsBooked(): void
    {
        $this->update([
            'status'      => self::STATUS_BOOKED,
            'recorded_at' => now(),
        ]);
    }

    public function markAsPresent(): void
    {
        $this->update([
            'status'      => self::STATUS_PRESENT,
            'recorded_at' => now(),
        ]);
    }

    public function markAsLate(): void
    {
        $this->update([
            'status'      => self::STATUS_LATE,
            'recorded_at' => now(),
        ]);
    }

    public function markAsAbsent(): void
    {
        $this->update([
            'status'      => self::STATUS_ABSENT,
            'recorded_at' => now(),
        ]);
    }

    public function cancel(): void
    {
        $this->update([
            'status'      => self::STATUS_CANCELLED,
            'recorded_at' => now(),
        ]);
    }
}
