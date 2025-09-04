<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MissionCriteria extends Model
{
    use HasFactory;

    protected $table = 'mission_criteria';

    // completion|score|attendance|time|sequence (boleh tambah lain: custom)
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

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }

    // Normalisasi config untuk evaluator
    public function normalized(): array
    {
        return [
            'type'   => strtolower($this->type),
            'config' => (array) $this->config_json,
        ];
    }
}
