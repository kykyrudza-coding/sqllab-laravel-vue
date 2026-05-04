<?php

namespace App\Modules\Progress\DTO;

final readonly class ProgressStatsData
{
    public function __construct(
        public int $totalCompleted,
        public int $totalAttempted,
        public array $byLevel = [],
    ) {}

    public function toArray(): array
    {
        return [
            'total_completed' => $this->totalCompleted,
            'total_attempted' => $this->totalAttempted,
            'by_level' => $this->byLevel,
        ];
    }
}
