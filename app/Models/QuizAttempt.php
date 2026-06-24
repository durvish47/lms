<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    protected $fillable = [
        'quiz_id',
        'user_id',
        'attempt_number',
        'score_percentage',
        'total_questions',
        'correct_answers',
        'incorrect_answers',
        'started_at',
        'submitted_at',
        'is_passed',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
        'is_passed' => 'boolean',
    ];

    public function quiz()
    {
        return $this->belongsTo(
            Quiz::class
        );
    }

    public function user()
    {
        return $this->belongsTo(
            User::class
        );
    }

    public function questionAttempts()
    {
        return $this->hasMany(
            QuestionAttempt::class
        );
    }
}