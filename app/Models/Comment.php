<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'parent_id',
        'material_id',
        'user_id',
        'content',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /** Parent comment */
    public function parent(): BelongsTo { return $this->belongsTo(Comment::class, 'parent_id'); }
    /** Replies */
    public function replies(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(Comment::class, 'parent_id'); }

    public function material(): BelongsTo { return $this->belongsTo(Material::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    /**
     * Get formatted creation date.
     */
    public function getFormattedCreatedAtAttribute(): string
    {
        return $this->created_at->format('d/m/Y H:i');
    }

    /**
     * Get time ago format.
     */
    public function getTimeAgoAttribute(): string
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Check if comment was posted by a teacher.
     */
    public function isFromTeacher(): bool
    {
        return $this->user->isTeacher() || $this->user->isOwner();
    }

    /**
     * Check if comment was posted by a student.
     */
    public function isFromStudent(): bool
    {
        return $this->user->isStudent();
    }

    /**
     * Get comment author role display.
     */
    public function getAuthorRoleAttribute(): string
    {
        return $this->user->getRoleDisplayName();
    }

    /**
     * Get comment author color based on role.
     */
    public function getAuthorColorAttribute(): string
    {
        return match ($this->user->role) {
            'owner' => 'purple',
            'teacher' => 'blue',
            'student' => 'green',
            'parent' => 'orange',
            default => 'gray',
        };
    }

    /**
     * Get truncated content for preview.
     */
    public function getTruncatedContentAttribute(): string
    {
        return \Str::limit($this->content, 100);
    }

    /**
     * Check if comment is long and needs truncation.
     */
    public function isLong(): bool
    {
        return strlen($this->content) > 100;
    }
}

