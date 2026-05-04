<?php

namespace App\Modules\Analysis\DTO;

final readonly class SqlAnalysisData
{
    /**
     * @param  array<int, string>  $executionSteps
     * @param  array<int, array{title: string, detail: string, impact: string}>  $bottlenecks
     * @param  array<int, string>  $optimizations
     * @param  array<int, array{statement: string, reason: string, expected_effect: string}>  $indexRecommendations
     */
    public function __construct(
        public string $summary,
        public array $executionSteps,
        public array $bottlenecks,
        public array $optimizations,
        public array $indexRecommendations,
        public ?string $rewrittenQuery,
    ) {}

    public function toArray(): array
    {
        return [
            'summary' => $this->summary,
            'execution_steps' => $this->executionSteps,
            'bottlenecks' => $this->bottlenecks,
            'optimizations' => $this->optimizations,
            'index_recommendations' => $this->indexRecommendations,
            'rewritten_query' => $this->rewrittenQuery,
        ];
    }
}
