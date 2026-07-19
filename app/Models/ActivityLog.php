<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tenant_id',
        'action',
        'details',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'details' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user who performed the action.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the tenant associated with the action.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Common activity types.
     */
    public const ACTIVITY_TYPES = [
        'login' => 'User logged in',
        'logout' => 'User logged out',
        'impersonate_start' => 'Impersonation started',
        'impersonate_stop' => 'Impersonation stopped',
        'material_viewed' => 'Material viewed',
        'assignment_submitted' => 'Assignment submitted',
        'assignment_graded' => 'Assignment graded',
        'program_completed' => 'Program completed',
        'certificate_generated' => 'Certificate generated',
        'invoice_created' => 'Invoice created',
        'invoice_voided' => 'Invoice canceled',
        'invoice_reminder_sent' => 'Invoice reminder sent',
        'payment_made' => 'Payment made',
        'schedule_created' => 'Schedule created',
        'attendance_recorded' => 'Attendance recorded',
        'comment_posted' => 'Comment posted',
        'user_created' => 'User created',
        'user_updated' => 'User updated',
        'program_created' => 'Program created',
        'material_created' => 'Material created',
        'assignment_created' => 'Assignment created',
        'reward.points' => 'Mission reward: points',
        'reward.badge' => 'Mission reward: badge',
        'reward.certificate' => 'Mission reward: certificate',
        'mission_level_up' => 'Mission level up',
        'mission_progress' => 'Mission progress updated',
        'mission_completed' => 'Mission completed',
    ];

    /**
     * Log an activity.
     */
    public static function logActivity(
        string $action,
        ?User $user = null,
        ?Tenant $tenant = null,
        array $details = [],
        ?string $ipAddress = null,
        ?string $userAgent = null
    ): self {
        return self::create([
            'user_id' => $user?->id,
            'tenant_id' => $tenant?->id ?? $user?->tenant_id,
            'action' => $action,
            'details' => $details,
            'ip_address' => $ipAddress ?? request()->ip(),
            'user_agent' => $userAgent ?? request()->userAgent(),
        ]);
    }

    /**
     * Get formatted creation date.
     */
    public function getFormattedCreatedAtAttribute(): string
    {
        return $this->created_at->format('d/m/Y H:i:s');
    }

    /**
     * Get time ago format.
     */
    public function getTimeAgoAttribute(): string
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Get action display name.
     */
    public function getActionDisplayNameAttribute(): string
    {
        return self::ACTIVITY_TYPES[$this->action] ?? $this->action;
    }

    /**
     * Get user name or 'System' if no user.
     */
    public function getUserNameAttribute(): string
    {
        return $this->user?->name ?? 'System';
    }

    /**
     * Get tenant name or 'Global' if no tenant.
     */
    public function getTenantNameAttribute(): string
    {
        return $this->tenant?->name ?? 'Global';
    }

    /**
     * Get activity icon based on action type.
     */
    public function getIconAttribute(): string
    {
        return match ($this->action) {
            'login', 'logout' => 'user',
            'impersonate_start', 'impersonate_stop' => 'user-circle',
            'material_viewed' => 'eye',
            'assignment_submitted', 'assignment_graded' => 'document-text',
            'program_completed' => 'academic-cap',
            'certificate_generated' => 'badge-check',
            'invoice_created', 'invoice_voided', 'invoice_reminder_sent', 'payment_made' => 'currency-dollar',
            'schedule_created' => 'calendar',
            'attendance_recorded' => 'check-circle',
            'comment_posted' => 'chat-bubble-left',
            'user_created', 'user_updated' => 'user-plus',
            'program_created' => 'book-open',
            'material_created' => 'document-plus',
            'assignment_created' => 'clipboard-document-list',
            'reward.points', 'reward.badge', 'reward.certificate' => 'sparkles',
            'mission_level_up' => 'arrow-trending-up',
            'mission_progress' => 'chart-bar',
            'mission_completed' => 'check-circle',
            default => 'information-circle',
        };
    }

    /**
     * Get activity color based on action type.
     */
    public function getColorAttribute(): string
    {
        return match ($this->action) {
            'login' => 'green',
            'logout' => 'gray',
            'impersonate_start' => 'amber',
            'impersonate_stop' => 'slate',
            'material_viewed' => 'blue',
            'assignment_submitted' => 'yellow',
            'assignment_graded' => 'purple',
            'program_completed' => 'green',
            'certificate_generated' => 'indigo',
            'invoice_created' => 'orange',
            'invoice_voided' => 'gray',
            'invoice_reminder_sent' => 'blue',
            'payment_made' => 'green',
            'schedule_created' => 'blue',
            'attendance_recorded' => 'green',
            'comment_posted' => 'blue',
            'user_created', 'user_updated' => 'purple',
            'program_created' => 'indigo',
            'material_created' => 'blue',
            'assignment_created' => 'yellow',
            'reward.points', 'reward.badge', 'reward.certificate' => 'emerald',
            'mission_level_up' => 'emerald',
            'mission_progress' => 'blue',
            'mission_completed' => 'emerald',
            default => 'gray',
        };
    }

    /**
     * Get browser name from user agent.
     */
    public function getBrowserAttribute(): string
    {
        if (!$this->user_agent) {
            return 'Unknown';
        }

        $userAgent = $this->user_agent;

        if (strpos($userAgent, 'Chrome') !== false) {
            return 'Chrome';
        } elseif (strpos($userAgent, 'Firefox') !== false) {
            return 'Firefox';
        } elseif (strpos($userAgent, 'Safari') !== false) {
            return 'Safari';
        } elseif (strpos($userAgent, 'Edge') !== false) {
            return 'Edge';
        } elseif (strpos($userAgent, 'Opera') !== false) {
            return 'Opera';
        }

        return 'Unknown';
    }

    /**
     * Get platform from user agent.
     */
    public function getPlatformAttribute(): string
    {
        if (!$this->user_agent) {
            return 'Unknown';
        }

        $userAgent = $this->user_agent;

        if (strpos($userAgent, 'Windows') !== false) {
            return 'Windows';
        } elseif (strpos($userAgent, 'Mac') !== false) {
            return 'macOS';
        } elseif (strpos($userAgent, 'Linux') !== false) {
            return 'Linux';
        } elseif (strpos($userAgent, 'Android') !== false) {
            return 'Android';
        } elseif (strpos($userAgent, 'iOS') !== false) {
            return 'iOS';
        }

        return 'Unknown';
    }
}

