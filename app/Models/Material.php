<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class Material extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'created_by',
        'program_id',
        'title',
        'content',
        'file_path',
        'order',
        'level', // NEW (nullable) — default ikut program
    ];

    protected $casts = [
        'order'      => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = ['file_url', 'has_file', 'excerpt'];

    // alias body <-> content
    public function getBodyAttribute(): ?string { return $this->attributes['content'] ?? null; }
    public function setBodyAttribute($value): void { $this->attributes['content'] = $value; }

    // helpers
    public function getFileUrlAttribute(): ?string
    {
        if (!$this->file_path) return null;
        if (Storage::disk('public')->exists($this->file_path)) return Storage::disk('public')->url($this->file_path);
        return filter_var($this->file_path, FILTER_VALIDATE_URL) ? $this->file_path : null;
    }
    public function getHasFileAttribute(): bool { return !empty($this->file_path); }

    public function getExcerptAttribute(): ?string
    {
        $text = trim(strip_tags((string) ($this->content ?? '')));
        if ($text === '') return null;
        return mb_strlen($text) > 160 ? mb_substr($text, 0, 160) . '…' : $text;
    }

    // default order per tenant+program
    protected static function booted(): void
    {
        static::creating(function (Material $m) {
            if (is_null($m->order)) {
                $q = self::query();
                if (Schema::hasColumn('materials', 'tenant_id')) $q->where('tenant_id', $m->tenant_id);
                if (Schema::hasColumn('materials', 'program_id')) $q->where('program_id', $m->program_id);
                $m->order = (int) $q->max('order') + 1;
            }
        });
    }

    // scopes
    public function scopeForTenant($q, int $tenantId) { return Schema::hasColumn('materials','tenant_id') ? $q->where('tenant_id',$tenantId) : $q; }
    public function scopeInProgram($q, int $programId) { return $q->where('program_id', $programId); }
    public function scopeSearch($q, ?string $s) { return !$s ? $q : $q->where(fn($qq)=>$qq->where('title','like',"%{$s}%")->orWhere('content','like',"%{$s}%")); }
    public function scopeOrdered($q, string $dir='asc') { return $q->orderBy('order',$dir)->orderBy('id',$dir); }

    // relations
    public function program(): BelongsTo { return $this->belongsTo(Program::class, 'program_id'); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }

    public function comments(): HasMany
    {
        if (class_exists(\App\Models\MaterialComment::class)) {
            return $this->hasMany(\App\Models\MaterialComment::class, 'material_id');
        }
        return $this->hasMany(\App\Models\Comment::class, 'material_id');
    }

    // navigation helpers
    public function getNextMaterial(): ?self
    {
        if (!$this->program) return null;
        return $this->program->materials()
            ->when(Schema::hasColumn('materials','tenant_id'), fn($q)=>$q->where('tenant_id',$this->tenant_id))
            ->where('order','>',$this->order)->ordered('asc')->first();
    }

    public function getPreviousMaterial(): ?self
    {
        if (!$this->program) return null;
        return $this->program->materials()
            ->when(Schema::hasColumn('materials','tenant_id'), fn($q)=>$q->where('tenant_id',$this->tenant_id))
            ->where('order','<',$this->order)->ordered('desc')->first();
    }

    /** Level efektif: pakai material.level jika ada, kalau tidak pakai program.difficulty */
    public function getEffectiveLevelAttribute(): ?string
    {
        if ($this->level) return strtolower($this->level);
        return $this->program?->level;
    }
}
