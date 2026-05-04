<?php

namespace App\Modules\Progress\Models;

use Illuminate\Database\Eloquent\Model;

class UserProgress extends Model
{
    protected $fillable = [
        'user_id',
        'exercise_id',
        'status',
        'attempts_count',
        'completed_at',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
    ];
}
