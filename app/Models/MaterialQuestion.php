<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_id',
        'question',
        'options',
        'correct_key',
        'order',
    ];

    protected $casts = [
        'options' => 'array',
    ];

    public function material()
    {
        return $this->belongsTo(Material::class);
    }
}
