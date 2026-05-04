<?php

namespace App\Modules\Sandbox\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Exercise\Models\Exercise;
use App\Modules\Progress\Services\ProgressService;
use App\Modules\Sandbox\Http\Requests\RunQueryRequest;
use App\Modules\Sandbox\Http\Resources\QueryResultResource;
use App\Modules\Sandbox\Services\QueryRunner;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;

class QueryController extends Controller
{
    public function __construct(
        private readonly QueryRunner $runner,
        private readonly ProgressService $progress,
    ) {}

    public function run(RunQueryRequest $request, Exercise $exercise): JsonResponse
    {
        $sql = $request->input('query');

        try {
            $result = $this->runner->run($exercise, $sql);
        } catch (InvalidArgumentException $e) {
            abort(422, $e->getMessage());
        }

        $this->progress->recordAttempt(
            $request->user(),
            $exercise->id,
            $result->isCorrect
        );

        return ApiResponse::success(new QueryResultResource($result));
    }
}
