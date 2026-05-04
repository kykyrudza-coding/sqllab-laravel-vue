<?php

namespace App\Modules\Progress\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Progress\Http\Resources\ProgressResource;
use App\Modules\Progress\Services\ProgressService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProgressController extends Controller
{
    public function __construct(
        private readonly ProgressService $progress
    ) {}

    public function index(Request $request): JsonResponse
    {
        $progress = $this->progress->forUser($request->user());

        return ApiResponse::success(
            ProgressResource::collection($progress)
        );
    }

    public function stats(Request $request): JsonResponse
    {
        $stats = $this->progress->statsForUser($request->user())->toArray();

        return ApiResponse::success($stats);
    }
}
