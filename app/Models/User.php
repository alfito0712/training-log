<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\WeightTraining;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'weekly_goal_km'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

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
            'weekly_goal_km' => 'decimal:2',
        ];
    }
    public function trainings(): HasMany
{
    return $this->hasMany(Training::class);
}

public function schedules(): HasMany
{
    return $this->hasMany(Schedule::class);
}

public function weightTrainings(): HasMany
{
    return $this->hasMany(WeightTraining::class);
}
}
