<?php

namespace App\Modules\Exercise\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class ExerciseServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Route::middleware('api')->group(function () {
            $this->loadRoutesFrom(__DIR__.'/../routes.php');
        });
        $this->loadMigrationsFrom(__DIR__.'/../../../../database/migrations');
    }
}
