<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UserMissionProgress extends Model
{
    protected $table = 'user_mission_progress';

    public const STATUS_PENDING     = 'pending';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_COMPLETED   = 'completed';
    public const STATUS_FAILED      = 'failed';

    protected $fillable = [
        'mission_id',
        'user_id',
        'status',         // pending|in_progress|completed|failed
        'progress_json',  // detail progress per kriteria
        'completed_at',
    ];

    protected $casts = [
        'progress_json' => 'array',
        'completed_at'  => 'datetime',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
    ];

    // -------- Relations --------
    public function mission(): BelongsTo { return $this->belongsTo(Mission::class, 'mission_id'); }
    public function user(): BelongsTo    { return $this->belongsTo(User::class, 'user_id'); }

    // -------- Scopes --------
    public function scopeForUser($q, $userId)   { return $q->where($this->getTable().'.user_id', $userId); }
    public function scopeForMissions($q, $ids)  { return $q->whereIn($this->getTable().'.mission_id', (array) $ids); }

    // Filter by tenant melalui join mission (karena tabel ini tidak menyimpan tenant_id)
    public function scopeForTenant($q, int $tenantId)
    {
        $tbl = $this->getTable();
        $mTbl = (new Mission)->getTable();
        return $q->whereExists(function($sub) use ($tenantId, $tbl, $mTbl) {
            $sub->from($mTbl)
                ->whereColumn("$mTbl.id", "$tbl.mission_id")
                ->where("$mTbl.tenant_id", $tenantId);
        });
    }

    // -------- Helpers --------
    public function getIsCompletedAttribute(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function markCompleted(): void
    {
        $this->status = self::STATUS_COMPLETED;
        $this->completed_at = now();
        $this->save();
    }

    public function markFailed(): void
    {
        $this->status = self::STATUS_FAILED;
        $this->save();
    }

    public function ensureInProgress(): void
    {
        if ($this->status === null || $this->status === self::STATUS_PENDING) {
            $this->status = self::STATUS_IN_PROGRESS;
            $this->save();
        }
    }

    /**
     * Set atau merge progress kriteria.
     * $key: identifier kriteria (mis. "completion.program:12", "score.assignment:5").
     */
    public function setProgress(string $key, $value): void
    {
        $data = (array) ($this->progress_json ?? []);
        $data[$key] = $value;
        $this->progress_json = $data;
        $this->save();
    }

    public function getProgress(string $key, $default = null)
    {
        $data = (array) ($this->progress_json ?? []);
        return $data[$key] ?? $default;
    }
}
