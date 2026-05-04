<?php

use App\Modules\Sandbox\Http\Controllers\QueryController;
use Illuminate\Support\Facades\Route;

Route::prefix('api')->middleware('auth:sanctum')->group(function () {
    Route::post('exercises/{exercise}/run', [QueryController::class, 'run']);
});
