<?php

use App\Modules\Analysis\Providers\AnalysisServiceProvider;
use App\Modules\Auth\Providers\AuthServiceProvider;
use App\Modules\Exercise\Providers\ExerciseServiceProvider;
use App\Modules\Progress\Providers\ProgressServiceProvider;
use App\Modules\Sandbox\Providers\SandboxServiceProvider;
use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,

    // Modules
    AuthServiceProvider::class,
    ExerciseServiceProvider::class,
    SandboxServiceProvider::class,
    AnalysisServiceProvider::class,
    ProgressServiceProvider::class,
];
