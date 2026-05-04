<?php

namespace App\Modules\Exercise\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\JsonApi\JsonApiResource;

class HintResource extends JsonApiResource
{
    public function toType(Request $request): string
    {
        return 'hints';
    }

    public function toAttributes(Request $request): array
    {
        return [
            'text' => $this->text,
            'order' => $this->order,
        ];
    }
}
