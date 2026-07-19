<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * MissionReward
 * ---------------------------------------------------------
 * - Tipe bawaan: badge|certificate|points|unlock_level
 * - config_json: payload dinamis per tipe (selalu array)
 * - Kompatibel dengan MissionEvaluator::applySingleReward(...)
 */
class MissionReward extends Model
{
    use HasFactory;

    /** badge|certificate|points|unlock_level */
    public const TYPES = ['badge','certificate','points','unlock_level'];

    protected $fillable = [
        'mission_id',
        'type',
        'config_json', // contoh: { "badge_code":"B-STARTER", "points":100, "certificate_template_id":..., "unlock_level":"intermediate" }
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
            // Jika tipe tidak valid, fallback ke 'badge' agar aman untuk UI
            $this->type = in_array($t, self::TYPES, true) ? $t : 'badge';
        } else {
            $this->type = 'badge';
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
    /** Ambil nilai dari config_json dengan default */
    public function config(string $key, mixed $default = null): mixed
    {
        $cfg = (array) $this->config_json;
        return data_get($cfg, $key, $default);
    }

    /** Human-readable label untuk badge code */
    public static function badgeLabel(string $code): string
    {
        return static::badgeMap()[$code] ?? str_replace('_', ' ', ucwords(strtolower($code), '_'));
    }

    /** Dapatkan display text untuk reward ini */
    public function displayText(): string
    {
        $cfg = (array) $this->config_json;
        return match ($this->type) {
            'points'       => '⭐ +' . (int)($cfg['points'] ?? 0) . ' Poin',
            'badge'        => '🏅 ' . static::badgeLabel($cfg['badge_code'] ?? $cfg['badge_label'] ?? 'Lencana'),
            'certificate'  => '📜 Sertifikat',
            'unlock_level' => '🔓 Level ' . ucfirst($cfg['unlock_level'] ?? 'Berikutnya'),
            default        => '🎁 ' . ucfirst($this->type),
        };
    }

    /** Mapping badge codes → human-readable Indonesian names */
    public static function badgeMap(): array
    {
        return [
            'STARTER'         => 'Bintang Pemula',
            'B-STARTER'       => 'Bintang Pemula',
            'QUICK_LEARNER'   => 'Pembelajar Cepat',
            'HONEST_STAR'     => 'Bintang Kejujuran',
            'HARDWORKER'      => 'Pekerja Keras',
            'PERFECT_SCORE'   => 'Nilai Sempurna',
            'PERFECT_ATTEND'  => 'Hadir Sempurna',
            'TEAM_PLAYER'     => 'Pemain Tim',
            'CREATIVE_MIND'   => 'Pemikir Kreatif',
            'PROBLEM_SOLVER'  => 'Pemecah Masalah',
            'LEADER'          => 'Pemimpin',
            'HELPER'          => 'Suka Menolong',
            'DISCIPLINED'     => 'Siswa Disiplin',
            'FAST_FINISHER'   => 'Penyelesai Cepat',
            'TOP_SCORER'      => 'Peraih Nilai Tertinggi',
            'MARATHON'        => 'Pelari Marathon',
            'EXPLORER'        => 'Penjelajah Ilmu',
            'SCHOLAR'         => 'Cendekiawan',
            'MENTOR'          => 'Mentor Sebaya',
            'RISING_STAR'     => 'Bintang Baru',
            'GOLD_MEDAL'      => 'Medali Emas',
            'SILVER_MEDAL'    => 'Medali Perak',
            'BRONZE_MEDAL'    => 'Medali Perunggu',
        ];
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
        $this->attributes['type'] = in_array($t, self::TYPES, true) ? $t : 'badge';
    }

    public function setConfigJsonAttribute($value): void
    {
        $this->attributes['config_json'] = json_encode(is_array($value) ? $value : (array) $value);
        // cast akan mengembalikan sebagai array saat diakses
    }
}
