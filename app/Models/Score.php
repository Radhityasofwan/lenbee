<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Score extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'student_id',
        'program_id',
        'assignment_id',
        'score',
        'max_score',
        'score_type',
        'weight',
        'notes',
        'recorded_at',
    ];

    protected $casts = [
        'score'       => 'decimal:2',
        'max_score'   => 'decimal:2',
        'weight'      => 'decimal:2',
        'recorded_at' => 'datetime',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    /* =========================
       RELATIONS
       ========================= */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    /* =========================
       ACCESSORS / HELPERS
       ========================= */
    public function getPercentageAttribute(): ?float
    {
        $max = (float) ($this->max_score ?? 100);
        if ($max <= 0) return null;

        return round(((float)$this->score / $max) * 100, 2);
    }

    public function getLetterGradeAttribute(): string
    {
        $p = (float) ($this->percentage ?? $this->score);
        return match (true) {
            $p >= 90 => 'A',
            $p >= 80 => 'B',
            $p >= 70 => 'C',
            $p >= 60 => 'D',
            default  => 'F',
        };
    }

    public function isPassing(): bool
    {
        $p = (float) ($this->percentage ?? $this->score);
        return $p >= 60;
    }

    public function getStatusAttribute(): string
    {
        return $this->isPassing() ? 'Lulus' : 'Tidak Lulus';
    }

    /** Tailwind color hint (tanpa spesifik tone). */
    public function getColorAttribute(): string
    {
        $p = (float) ($this->percentage ?? $this->score);
        return match (true) {
            $p >= 90 => 'green',
            $p >= 80 => 'blue',
            $p >= 70 => 'yellow',
            $p >= 60 => 'orange',
            default  => 'red',
        };
    }
}
