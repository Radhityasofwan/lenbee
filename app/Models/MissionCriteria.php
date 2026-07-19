<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * MissionCriteria
 * ---------------------------------------------------------
 * - Tipe bawaan: completion|score|attendance|time|sequence|custom
 * - config_json: payload dinamis per tipe (selalu array)
 * - Kompatibel dengan MissionEvaluator::checkCriterion(...)
 */
class MissionCriteria extends Model
{
    use HasFactory;

    protected $table = 'mission_criteria';

    /** completion|score|attendance|time|sequence|custom */
    public const TYPES = ['completion','score','attendance','time','sequence','custom'];

    protected $fillable = [
        'mission_id',
        'type',
        'config_json', // payload dinamis per tipe
    ];

    protected $casts = [
        'config_json' => 'array',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    /* =========================================================
     |                       BOOT HOOKS
     ==========================================================*/
    protected static function booted(): void
    {
        static::creating(function (self $m) {
            $m->normalizeType();
            $m->ensureArrayConfig();
        });

        static::updating(function (self $m) {
            $m->normalizeType();
            $m->ensureArrayConfig();
        });
    }

    protected function normalizeType(): void
    {
        if (!empty($this->type)) {
            $t = strtolower((string) $this->type);
            $this->type = in_array($t, self::TYPES, true) ? $t : 'custom';
        } else {
            $this->type = 'custom';
        }
    }

    protected function ensureArrayConfig(): void
    {
        $cfg = $this->config_json;
        if (!is_array($cfg)) {
            $this->config_json = (array) $cfg ?: [];
        }
    }

    /* =========================================================
     |                         RELATIONS
     ==========================================================*/
    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }

    /* =========================================================
     |                          SCOPES
     ==========================================================*/
    public function scopeForMission($q, int $missionId)
    {
        return $q->where($this->getTable().'.mission_id', $missionId);
    }

    public function scopeOfType($q, string|array $types)
    {
        $types = array_map(fn($v) => strtolower((string) $v), (array) $types);
        return $q->whereIn($this->getTable().'.type', $types);
    }

    /* =========================================================
     |                         HELPERS
     ==========================================================*/
    /** Normalisasi config untuk evaluator */
    public function normalized(): array
    {
        return [
            'type'   => strtolower($this->type),
            'config' => (array) $this->config_json,
        ];
    }

    /** Ambil nilai dari config_json dengan default */
    public function config(string $key, mixed $default = null): mixed
    {
        $cfg = (array) $this->config_json;
        return data_get($cfg, $key, $default);
    }

    /** Merge config_json secara aman */
    public function mergeConfig(array $attrs): self
    {
        $this->config_json = array_replace((array) $this->config_json, $attrs);
        return $this;
    }

    /* =========================================================
     |                        MUTATORS
     ==========================================================*/
    public function setTypeAttribute($value): void
    {
        $t = strtolower((string) $value);
        $this->attributes['type'] = in_array($t, self::TYPES, true) ? $t : 'custom';
    }

    public function setConfigJsonAttribute($value): void
    {
        $this->attributes['config_json'] = json_encode(is_array($value) ? $value : (array) $value);
        // cast akan mengembalikan sebagai array saat diakses
    }
}
