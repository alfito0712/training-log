<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WeightTrainingExercise extends Model
{
    protected $fillable = [
        'weight_training_id',
        'exercise_name',
        'sets',
        'reps',
        'weight_kg',
    ];

    protected function casts(): array
    {
        return [
            'sets' => 'integer',
            'reps' => 'integer',
            'weight_kg' => 'decimal:2',
        ];
    }

    public function weightTraining(): BelongsTo
    {
        return $this->belongsTo(WeightTraining::class);
    }
}