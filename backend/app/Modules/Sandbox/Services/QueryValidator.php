<?php

namespace App\Modules\Sandbox\Services;

use InvalidArgumentException;

class QueryValidator
{
    private const array FORBIDDEN = [
        'DROP', 'DELETE', 'UPDATE', 'INSERT', 'ALTER', 'CREATE',
        'TRUNCATE', 'ATTACH', 'DETACH', 'PRAGMA',
    ];

    public function validate(string $query): void
    {
        $normalized = strtoupper(preg_replace('/\s+/', ' ', trim($query)));

        foreach (self::FORBIDDEN as $keyword) {
            // match keyword at start of statement or after semicolon
            if (preg_match('/(?:^|;)\s*'.$keyword.'\b/', $normalized)) {
                throw new InvalidArgumentException("Statement '$keyword' is not allowed in sandbox.");
            }
        }

        if (! str_starts_with($normalized, 'SELECT')) {
            throw new InvalidArgumentException('Only SELECT queries are allowed.');
        }
    }
}
