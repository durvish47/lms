<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Group extends Model
{
    protected $fillable = [
        'organization_id',
        'name',
        'description',
        'status',
        'created_by',
    ];

    public function organization()
    {
        return $this->belongsTo(
            Organization::class
        );
    }

    public function creator()
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function trainers()
    {
        return $this->belongsToMany(
            User::class,
            'group_trainers',
            'group_id',
            'trainer_id'
        );
    }

    public function learners()
    {
        return $this->belongsToMany(
            User::class,
            'group_learners',
            'group_id',
            'learner_id'
        );
    }

    public function messages(): HasMany
    {
        return $this->hasMany(GroupMessage::class);
    }

    public function latestMessage()
    {
        return $this->hasOne(GroupMessage::class)->latestOfMany();
    }
}
