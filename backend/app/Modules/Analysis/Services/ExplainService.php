<?php

namespace App\Modules\Analysis\Services;

use App\Modules\Exercise\Models\Exercise;
use App\Modules\Sandbox\Services\QueryRunner;

readonly class ExplainService
{
    public function __construct(
        private QueryRunner $runner
    ) {}

    public function explain(Exercise $exercise, string $query): string
    {
        return $this->runner->explain($exercise, $query);
    }
}
