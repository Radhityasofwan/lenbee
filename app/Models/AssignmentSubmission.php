<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssignmentSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'assignment_id',
        'student_id',
        'tenant_id',
        'content',
        'answer_file_path',
        'answer_upload_count',
        'override_upload_limit',
        'submitted_at',
        'grade',
        'feedback',
        'graded_at',
        'status',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'graded_at'    => 'datetime',
        'grade'        => 'decimal:2',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    public const STATUSES = [
        'in_progress' => 'In Progress',
        'submitted'   => 'Submitted',
        'graded'      => 'Graded',
        // legacy/compat
        'pending'     => 'Pending',
        'completed'   => 'Completed',
    ];

    /** Relationships */
    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /** ←—— Tambahan penting: relasi jawaban */
    public function answers(): HasMany
    {
        return $this->hasMany(AssignmentAnswer::class, 'submission_id');
    }

    /** Accessors/helpers */
    public function getStatusDisplayNameAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function isPending(): bool
    {
        return in_array($this->status, ['pending', 'in_progress'], true);
    }

    public function isCompleted(): bool
    {
        return in_array($this->status, ['submitted', 'completed', 'graded'], true);
    }

    public function isGraded(): bool
    {
        return $this->status === 'graded' || ! is_null($this->graded_at);
    }

    public function isSubmitted(): bool
    {
        return ! is_null($this->submitted_at);
    }

    public function isLate(): bool
    {
        if (! $this->submitted_at || ! $this->assignment?->due_date) return false;
        return $this->submitted_at->isAfter($this->assignment->due_date);
    }

    public function getParsedContentAttribute(): array
    {
        if ($this->assignment?->isMultipleChoice() && $this->content) {
            return json_decode($this->content, true) ?? [];
        }
        return [];
    }

    public function markAsCompleted(): void
    {
        // "completed" pada konteks siswa = sudah submit.
        $this->update([
            'status'       => 'submitted',
            'submitted_at' => now(),
        ]);
    }

    /**
     * Grade the submission and sync to scores table (multi-tenant aware).
     */
    public function grade(float $grade, ?string $feedback = null): void
    {
        $this->update([
            'grade'     => $grade,
            'feedback'  => $feedback,
            'graded_at' => now(),
            'status'    => 'graded',
        ]);

        // ensure needed relations for tenant/program resolution
        $this->loadMissing('assignment', 'student');

        $tenantId  = $this->assignment->tenant_id ?? $this->student->tenant_id ?? null;
        $programId = $this->assignment->program_id ?? null;

        $scoreAttributes = [
            'score' => $grade,
            'notes' => $feedback,
        ];
        if ($tenantId !== null)  $scoreAttributes['tenant_id']  = $tenantId;
        if ($programId !== null) $scoreAttributes['program_id'] = $programId;

        Score::updateOrCreate(
            ['student_id' => $this->student_id, 'assignment_id' => $this->assignment_id],
            $scoreAttributes
        );
    }

    public function getGradePercentageAttribute(): ?float
    {
        return $this->grade !== null ? (float) $this->grade : null;
    }

    public function getGradeLetterAttribute(): ?string
    {
        if ($this->grade === null) return null;

        return match (true) {
            $this->grade >= 90 => 'A',
            $this->grade >= 80 => 'B',
            $this->grade >= 70 => 'C',
            $this->grade >= 60 => 'D',
            default            => 'F',
        };
    }
}
