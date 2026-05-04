<?php

namespace App\Modules\Progress\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\JsonApi\JsonApiResource;

class ProgressResource extends JsonApiResource
{
    public function toType(Request $request): string
    {
        return 'progress';
    }

    public function toAttributes(Request $request): array
    {
        return [
            'exercise_id' => $this->exercise_id,
            'status' => $this->status,
            'attempts_count' => $this->attempts_count,
            'completed_at' => $this->completed_at,
        ];
    }
}
