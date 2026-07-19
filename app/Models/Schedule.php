<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use App\Models\Program;
use App\Models\User;
use App\Models\Attendance;

class Schedule extends Model
{
    use HasFactory, Concerns\HasLevelAccess;

    protected $fillable = [
        'tenant_id', 'program_id', 'teacher_id', 'student_id',
        'title', 'description', 'start_time', 'end_time', 'scheduled_at',
        'type', 'location', 'note',
        'hourly_rate', 'session_report', 'status',
    ];

    protected $casts = [
        'start_time'   => 'datetime',
        'end_time'     => 'datetime',
        'scheduled_at' => 'datetime',
        'hourly_rate'  => 'decimal:2',
    ];

    // Status constants
    public const STATUS_SCHEDULED  = 'scheduled';
    public const STATUS_COMPLETED  = 'completed';
    public const STATUS_CANCELLED  = 'cancelled';

    public static function statusLabels(): array
    {
        return [
            self::STATUS_SCHEDULED => 'Terjadwal',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_CANCELLED => 'Dibatalkan',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Schedule $schedule) {
            if (is_null($schedule->tenant_id) && Auth::check()) {
                $schedule->tenant_id = Auth::user()->tenant_id;
            }
            if (empty($schedule->scheduled_at) && !empty($schedule->start_time)) {
                $schedule->scheduled_at = $schedule->start_time;
            }
        });

        static::updating(function (Schedule $schedule) {
            if (empty($schedule->scheduled_at) && !empty($schedule->start_time)) {
                $schedule->scheduled_at = $schedule->start_time;
            }
        });

        // Cascade delete: hapus invoice terkait ketika schedule dihapus
        static::deleting(function (Schedule $schedule) {
            // Ambil semua invoice terkait SEBELUM detach
            $invoices = $schedule->invoices()->with('schedules')->get();

            // Detach schedule dari semua invoice (hapus dari pivot table)
            $schedule->invoices()->detach();

            // Proses setiap invoice
            foreach ($invoices as $invoice) {
                // Hitung jumlah schedules yang tersisa (tidak termasuk schedule yang dihapus)
                $remainingSchedules = $invoice->schedules->filter(fn($s) => $s->id !== $schedule->id);

                if ($remainingSchedules->isEmpty()) {
                    // Invoice tidak punya schedule lain, hapus invoice
                    $invoice->delete();
                } else {
                    // Invoice masih punya schedule lain, update amount
                    $newTotal = $remainingSchedules->sum(fn($s) => $s->total_fee ?? 0);
                    $newCount = $remainingSchedules->count();
                    $invoice->update([
                        'amount'       => $newTotal,
                        'total_amount' => $newTotal,
                        'description'  => "Biaya les " . $invoice->issue_date?->translatedFormat('F Y') ?? now()->translatedFormat('F Y') . " — {$newCount} sesi",
                    ]);
                }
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

    public function privateAttendance(): HasOne
    {
        $rel = $this->hasOne(\App\Models\Attendance::class);
        $table = $this->getTable();
        if (\App\Support\SchemaCache::hasColumn($table, 'student_id')) {
            // aman untuk lazy load; tidak mereferensi kolom schedules di query attendances
            $rel->where('student_id', $this->student_id);
        } else {
            $rel->whereRaw('1=0');
        }

        return $rel;
    }

    // Invoice relation via pivot
    public function invoices(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(\App\Models\Invoice::class, 'schedule_invoice', 'schedule_id', 'invoice_id');
    }

    // Durasi dalam jam (desimal)
    public function getDurationAttribute(): float
    {
        if (!$this->start_time || !$this->end_time) return 0;
        return round($this->start_time->diffInMinutes($this->end_time) / 60, 2);
    }

    // Total biaya = durasi × tarif per jam
    public function getTotalFeeAttribute(): float
    {
        return round((float)($this->hourly_rate ?? 0) * $this->duration, 2);
    }

    // Status helpers
    public function isScheduled(): bool { return $this->status === self::STATUS_SCHEDULED; }
    public function isCompleted(): bool { return $this->status === self::STATUS_COMPLETED; }
    public function isCancelled(): bool { return $this->status === self::STATUS_CANCELLED; }

    public function getStatusLabelAttribute(): string
    {
        return self::statusLabels()[$this->status] ?? $this->status;
    }

    public function getIsDoneAttribute(): bool
    {
        $start = $this->start_time ?? $this->scheduled_at ?? ($this->start_at ?? null);
        return $this->end_time ? $this->end_time->isPast() : ($start ? now()->greaterThan($start) : false);
    }

    public function getStartTimeAttribute($value)
    {
        $raw = $value;
        if ($raw === null || $raw === '') {
            $raw = $this->attributes['scheduled_at'] ?? ($this->attributes['start_at'] ?? null);
        }
        if ($raw === null || $raw === '') {
            return null;
        }

        return $this->asDateTime($raw);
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
        $table = $this->getTable();
        $col = \App\Support\SchemaCache::hasColumn($table, 'scheduled_at')
            ? 'scheduled_at'
            : (\App\Support\SchemaCache::hasColumn($table, 'start_time')
                ? 'start_time'
                : (\App\Support\SchemaCache::hasColumn($table, 'start_at') ? 'start_at' : 'start_time'));

        return $query->where($col, '>=', now())->orderBy($col);
    }
}
