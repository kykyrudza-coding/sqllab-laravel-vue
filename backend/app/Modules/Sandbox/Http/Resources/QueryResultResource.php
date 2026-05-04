<?php

namespace App\Modules\Sandbox\Http\Resources;

use App\Modules\Sandbox\DTO\QueryResultData;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\JsonApi\JsonApiResource;

class QueryResultResource extends JsonApiResource
{
    public function toId(Request $request): string
    {
        return 'latest';
    }

    public function toType(Request $request): string
    {
        return 'query-results';
    }

    public function toAttributes(Request $request): array
    {
        /** @var QueryResultData $result */
        $result = $this->resource;

        return [
            'rows' => $result->rows,
            'columns' => $result->columns,
            'is_correct' => $result->isCorrect,
            'message' => $result->message,
        ];
    }
}
