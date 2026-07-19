<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AssignmentOption extends Model
{
    protected $fillable = ['question_id','label','text','is_correct','weight','order'];

    public function question(){ return $this->belongsTo(AssignmentQuestion::class, 'question_id'); }
}