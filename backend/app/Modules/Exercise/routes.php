<?php

use App\Modules\Exercise\Http\Controllers\ExerciseController;
use Illuminate\Support\Facades\Route;

Route::prefix('api')->middleware('auth:sanctum')->group(function () {
    Route::get('exercises', [ExerciseController::class, 'index']);
    Route::post('exercises', [ExerciseController::class, 'store']);
    Route::get('exercises/{exercise}', [ExerciseController::class, 'show']);
});
