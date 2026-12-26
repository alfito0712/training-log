<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WeightTraining extends Model
{
    protected $fillable = [
        'user_id',
        'training_date',
        'session_name',
        'duration',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'training_date' => 'date',
            'duration' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function exercises(): HasMany
    {
        return $this->hasMany(WeightTrainingExercise::class);
    }
}