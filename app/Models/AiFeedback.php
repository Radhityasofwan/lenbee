<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiFeedback extends Model
{
    use HasFactory;

    protected $table = 'ai_feedback';

    protected $fillable = [
        'tenant_id', 'student_id', 'assignment_id', 'teacher_id', 'message',
    ];

    protected $casts = [
        'dismissed_at' => 'datetime',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    /** Scope: feedback yang masih aktif (belum di-dismiss & < 3 hari) */
    public function scopeActive($query)
    {
        return $query->whereNull('dismissed_at')
            ->where('created_at', '>=', now()->subDays(3));
    }
}
