<?php

use App\Modules\Analysis\Http\Controllers\AnalysisController;
use Illuminate\Support\Facades\Route;

Route::prefix('api')->middleware('auth:sanctum')->group(function () {
    Route::post('exercises/{exercise}/analyze', [AnalysisController::class, 'analyze']);
});
