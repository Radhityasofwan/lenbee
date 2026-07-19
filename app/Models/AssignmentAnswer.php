<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssignmentAnswer extends Model
{
    use HasFactory;

    protected $table = 'assignment_answers'; // sesuaikan jika berbeda

    protected $fillable = [
        'submission_id',
        'question_id',
        'answer_text',
        'answer_file_path',
        'selected_option_ids', // disimpan json/array
        'score',               // opsional: hasil penilaian per soal
        'feedback',            // opsional
    ];

    protected $casts = [
        'selected_option_ids' => 'array',
        'score'               => 'decimal:2',
        'created_at'          => 'datetime',
        'updated_at'          => 'datetime',
    ];

    public function submission(): BelongsTo
    {
        return $this->belongsTo(AssignmentSubmission::class, 'submission_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(AssignmentQuestion::class, 'question_id');
    }
}
