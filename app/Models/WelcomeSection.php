<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WelcomeSection extends Model
{
    protected $fillable = [
        'section_key', 'title', 'subtitle', 'content_json', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'content_json' => 'array',
    ];

    /** Get content as array (decoded JSON) */
    public function getContentAttribute(): array
    {
        return is_string($this->content_json)
            ? json_decode($this->content_json, true) ?? []
            : ($this->content_json ?? []);
    }

    /** Get a specific section by key */
    public static function getSection(string $key): ?self
    {
        return static::where('section_key', $key)->where('is_active', true)->first();
    }

    /** Get all active sections ordered */
    public static function getActiveSections()
    {
        return static::where('is_active', true)->orderBy('sort_order')->get();
    }
}
