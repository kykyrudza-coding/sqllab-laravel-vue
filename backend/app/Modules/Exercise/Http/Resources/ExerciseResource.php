<?php

namespace App\Modules\Exercise\Http\Resources;

use App\Modules\Exercise\Models\Hint;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\JsonApi\JsonApiResource;

class ExerciseResource extends JsonApiResource
{
    public function toType(Request $request): string
    {
        return 'exercises';
    }

    public function toAttributes(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'title' => $this->title,
            'description' => $this->description,
            'level' => $this->level,
            'schema_sql' => $this->schema_sql,
            'order' => $this->order,
            'author' => $this->author ? [
                'id' => $this->author->id,
                'name' => $this->author->name,
                'email' => $this->author->email,
            ] : null,
            'is_owner' => $request->user()?->id === $this->user_id,
            'created_at' => $this->created_at,
            'hints' => $this->whenLoaded('hints', fn () => $this->hints
                ->map(fn (Hint $hint): array => [
                    'id' => $hint->id,
                    'text' => $hint->text,
                    'order' => $hint->order,
                ])
                ->values()
                ->all()),
        ];
    }
}
