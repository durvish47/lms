<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'organization_id',
        'created_by',
        'question_code',
        'question_type',
        'question_text',
        'correct_answer_text',
        'explanation',
        'marks',
        'difficulty_level',
        'is_active',
    ];

    public function quizzes()
    {
        return $this->belongsToMany(
            Quiz::class,
            'quiz_question'
        );
    }

    public function options()
    {
        return $this->hasMany(
            QuestionOption::class
        );
    }

    public function skills()
    {
        return $this->belongsToMany(
            Skill::class,
            'question_skill'
        );
    }
}