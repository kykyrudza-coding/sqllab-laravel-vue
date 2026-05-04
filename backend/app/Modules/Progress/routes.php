<?php

use App\Modules\Progress\Http\Controllers\ProgressController;
use Illuminate\Support\Facades\Route;

Route::prefix('api')->middleware('auth:sanctum')->group(function () {
    Route::get('progress', [ProgressController::class, 'index']);
    Route::get('progress/stats', [ProgressController::class, 'stats']);
});
