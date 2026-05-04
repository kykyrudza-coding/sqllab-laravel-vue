<?php

namespace App\Modules\Exercise\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Exercise\Http\Requests\CreateExerciseRequest;
use App\Modules\Exercise\Http\Resources\ExerciseResource;
use App\Modules\Exercise\Models\Exercise;
use App\Modules\Exercise\Services\ExerciseService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    public function __construct(
        private readonly ExerciseService $exercises
    ) {}

    public function index(Request $request): JsonResponse
    {
        $exercises = $this->exercises->list($request->query('level'));

        return ApiResponse::success(ExerciseResource::collection($exercises));
    }

    public function store(CreateExerciseRequest $request): JsonResponse
    {
        $exercise = $this->exercises->createForUser(
            $request->user(),
            $request->toDto()
        );

        return ApiResponse::success(new ExerciseResource($exercise), 201);
    }

    public function show(Exercise $exercise): JsonResponse
    {
        $exercise->load(['hints', 'author']);

        return ApiResponse::success(new ExerciseResource($exercise));
    }
}
