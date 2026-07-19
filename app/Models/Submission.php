<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Submission extends Model
{
    // kalau nama tabel sudah "submissions", baris ini opsional
    protected $table = 'submissions';

    protected $fillable = [
        'tenant_id',
        'assignment_id',
        'student_id',
        'file_path',
        'text',
        'submitted_at',
        'grade',
        'graded_by',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    // RELASI
    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function gradedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'graded_by');
    }
}
