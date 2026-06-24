<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $fillable = [
        'organization_id',
        'name',
        'description',
        'is_active',
    ];

    public function questions()
    {
        return $this->belongsToMany(
            Question::class,
            'question_skill'
        );
    }
}