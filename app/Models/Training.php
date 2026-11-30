<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Training extends Model
{
    protected $fillable = [
        'user_id',
        'training_date',
        'distance',
        'duration',
        'pace',
        'training_type',
        'steps',
        'calories',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'training_date' => 'date',
            'distance' => 'decimal:2',
            'duration' => 'integer',
            'pace' => 'integer',
            'steps' => 'integer',
            'calories' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}