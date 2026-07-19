<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiConversation extends Model
{
    use HasFactory;

    protected $table = 'ai_conversations';

    protected $fillable = [
        'uuid',
        'tenant_id',
        'user_id',
        'title',
        'context',
        'messages',
        'model_used',
    ];

    protected $casts = [
        'messages'  => 'array',
        'created_at'=> 'datetime',
        'updated_at'=> 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
