<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Organization;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'organization_id',
        'user_type',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function scopeTrainers($query)
    {
        return $query->role('trainer');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('superadmin');
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isTrainer(): bool
    {
        return $this->hasRole('trainer');
    }

    public function isLearner(): bool
    {
        return $this->hasRole('learner');
    }

    public function scopeSameOrganization($query)
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {
            return $query;
        }

        return $query->where(
            'organization_id',
            $user->organization_id
        );
    }

    public function badges()
    {
        return $this->belongsToMany(
            Badge::class,
            'user_badges'
        )
        ->withPivot('earned_at');
    }

    public function trainerGroups()
    {
        return $this->belongsToMany(
            Group::class,
            'group_trainers',
            'trainer_id',
            'group_id'
        );
    }

    public function learnerGroups()
    {
        return $this->belongsToMany(
            Group::class,
            'group_learners',
            'learner_id',
            'group_id'
        );
    }
}
