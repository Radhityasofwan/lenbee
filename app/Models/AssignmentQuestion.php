<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AssignmentQuestion extends Model
{
    protected $fillable = ['assignment_id','type','grading','prompt','points','order','settings'];
    protected $casts = ['settings'=>'array'];

    public function assignment(){ return $this->belongsTo(Assignment::class); }
    public function options(){ return $this->hasMany(AssignmentOption::class, 'question_id')->orderBy('order'); }
}