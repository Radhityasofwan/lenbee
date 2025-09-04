<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MissionReward extends Model
{
    use HasFactory;

    // badge|certificate|points|unlock_level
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

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }
}
