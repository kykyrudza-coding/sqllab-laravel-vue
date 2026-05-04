<?php

namespace App\Modules\Exercise\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exercise extends Model
{
    protected $fillable = [
        'user_id',
        'slug',
        'title',
        'description',
        'level',
        'schema_sql',
        'seed_sql',
        'expected_result',
        'order',
        'is_active',
    ];

    protected $casts = [
        'expected_result' => 'array',
        'is_active' => 'boolean',
    ];

    protected $hidden = [
        'expected_result',
        'seed_sql',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function hints(): HasMany
    {
        return $this->hasMany(Hint::class)->orderBy('order');
    }
}
