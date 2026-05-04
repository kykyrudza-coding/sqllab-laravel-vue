<?php

namespace App\Modules\Analysis\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Analysis\Http\Resources\AnalysisResource;
use App\Modules\Analysis\Models\QueryAnalysis;
use App\Modules\Analysis\Services\AiAnalysisService;
use App\Modules\Analysis\Services\ExplainService;
use App\Modules\Exercise\Models\Exercise;
use App\Modules\Sandbox\Http\Requests\RunQueryRequest;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;

class AnalysisController extends Controller
{
    public function __construct(
        private readonly ExplainService $explain,
        private readonly AiAnalysisService $ai,
    ) {}

    public function analyze(RunQueryRequest $request, Exercise $exercise): JsonResponse
    {
        $sql = $request->input('query');

        try {
            $explainOutput = $this->explain->explain($exercise, $sql);
        } catch (InvalidArgumentException $e) {
            abort(422, $e->getMessage());
        }

        $aiAnalysis = $this->ai->analyze($sql, $explainOutput);

        $record = QueryAnalysis::create([
            'user_id' => $request->user()->id,
            'exercise_id' => $exercise->id,
            'sql_query' => $sql,
            'explain_output' => $explainOutput,
            'ai_analysis' => $aiAnalysis->summary,
            'structured_analysis' => $aiAnalysis->toArray(),
            'created_at' => now(),
        ]);

        return ApiResponse::success(new AnalysisResource($record));
    }
}
