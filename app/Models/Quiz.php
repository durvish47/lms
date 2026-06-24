<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $fillable = [
        'organization_id',
        'topic_id',
        'chapter_id',
        'title',
        'description',
        'time_limit_minutes',
        'passing_percentage',
        'max_attempts',
        'is_published',
        'created_by',
    ];

    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }

    public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }

    public function questions()
    {
        return $this->belongsToMany(
            Question::class,
            'quiz_question'
        )->withPivot('sort_order');
    }

    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }
}