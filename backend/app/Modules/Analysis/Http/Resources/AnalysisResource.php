<?php

namespace App\Modules\Analysis\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\JsonApi\JsonApiResource;

class AnalysisResource extends JsonApiResource
{
    public function toType(Request $request): string
    {
        return 'analyses';
    }

    public function toAttributes(Request $request): array
    {
        return [
            'sql_query' => $this->sql_query,
            'explain_output' => $this->explain_output,
            'ai_analysis' => $this->ai_analysis,
            'structured_analysis' => $this->structured_analysis,
            'created_at' => $this->created_at,
        ];
    }
}
