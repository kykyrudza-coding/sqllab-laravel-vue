<?php

namespace App\Modules\Analysis\Models;

use Illuminate\Database\Eloquent\Model;

class QueryAnalysis extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'exercise_id',
        'sql_query',
        'explain_output',
        'ai_analysis',
        'structured_analysis',
        'created_at',
    ];

    protected $casts = [
        'structured_analysis' => 'array',
        'created_at' => 'datetime',
    ];
}
