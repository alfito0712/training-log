<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'user_id',
        'training_date',
        'training_type',
        'target_distance',
        'target_duration',
        'status',
        'description',
    ];

    protected $casts = [
        'training_date' => 'date',
        'target_distance' => 'decimal:2',
        'target_duration' => 'integer',
    ];
}