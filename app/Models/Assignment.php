<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, BelongsToMany};

class Assignment extends Model
{
    use HasFactory, Concerns\HasLevelAccess;

    protected $fillable = [
        'tenant_id','program_id','material_id','teacher_id',
        'title','description','type','due_date','level',
        'assign_scope', // NEW
    ];

    public const ASSIGN_SCOPES = ['auto','manual'];

    protected $casts = [
        'due_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public const TYPES = [
        'multiple_choice' => 'Multiple Choice',
        'true_false'      => 'True / False',
        'short_answer'    => 'Short Answer',
        'essay'           => 'Essay',
        'file_upload'     => 'File Upload',
        'matching'        => 'Matching',
    ];

    // RELATIONS
    public function program(): BelongsTo { return $this->belongsTo(Program::class); }
    public function material(): BelongsTo { return $this->belongsTo(Material::class); }
    public function teacher(): BelongsTo { return $this->belongsTo(User::class, 'teacher_id'); }
    public function submissions(): HasMany { return $this->hasMany(AssignmentSubmission::class); }
    public function scores(): HasMany { return $this->hasMany(Score::class); }
    public function questions(): HasMany { return $this->hasMany(AssignmentQuestion::class)->orderBy('order','asc'); }
    public function students(): BelongsToMany { return $this->belongsToMany(User::class, 'assignment_user'); }

    // ACCESSORS
    public function getTypeDisplayNameAttribute(): string { return self::TYPES[$this->type] ?? $this->type; }
    public function getTotalSubmissionsAttribute(): int { return $this->submissions()->count(); }
    public function getGradedSubmissionsAttribute(): int { return $this->submissions()->where('status','graded')->count(); }
    public function getPendingSubmissionsAttribute(): int
    {
        return $this->submissions()
            ->whereIn('status', ['submitted', 'completed'])
            ->count();
    }
    public function getAverageScoreAttribute(): float { return (float) $this->submissions()->whereNotNull('grade')->avg('grade'); }

    // HELPERS
    public function isMultipleChoice(): bool { return $this->type === 'multiple_choice'; }
    public function isTrueFalse(): bool { return $this->type === 'true_false'; }
    public function isShortAnswer(): bool { return $this->type === 'short_answer'; }
    public function isEssay(): bool { return $this->type === 'essay'; }
    public function isFileUpload(): bool { return $this->type === 'file_upload'; }
    public function isMatching(): bool { return $this->type === 'matching'; }
    public function isOverdue(): bool { return $this->due_date && $this->due_date->isPast(); }

    public function getSubmissionByStudent(User $student): ?AssignmentSubmission
    { return $this->submissions()->where('student_id', $student->id)->first(); }

    public function isSubmittedByStudent(User $student): bool
    { return $this->submissions()->where('student_id', $student->id)->whereNotNull('submitted_at')->exists(); }

    public function isGradedForStudent(User $student): bool
    { return $this->submissions()->where('student_id', $student->id)->where('status','graded')->exists(); }

    /** Level efektif: assignment.level || program.difficulty */
    public function getEffectiveLevelAttribute(): ?string
    {
        if ($this->level) return strtolower($this->level);
        return $this->program?->level;
    }
}
