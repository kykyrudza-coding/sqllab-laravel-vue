<?php

namespace App\Modules\Analysis\Services;

use App\Modules\Analysis\DTO\SqlAnalysisData;
use Prism\Prism\Enums\Provider;
use Prism\Prism\Enums\StructuredMode;
use Prism\Prism\Facades\Prism;
use Prism\Prism\Schema\ArraySchema;
use Prism\Prism\Schema\ObjectSchema;
use Prism\Prism\Schema\StringSchema;

class AiAnalysisService
{
    public function analyze(string $query, string $explainPlan): SqlAnalysisData
    {
        $response = Prism::structured()
            ->using(Provider::Gemini, config('services.ai.sql_model', 'gemini-2.5-flash'))
            ->usingStructuredMode(StructuredMode::Structured)
            ->withSchema($this->schema())
            ->withSystemPrompt('You are a senior SQLite performance analyst. Return only structured data that matches the provided schema. Write all user-facing text in Ukrainian. Be concise, practical, and do not include markdown.')
            ->withPrompt($this->prompt($query, $explainPlan))
            ->asStructured();

        return $this->normalize($response->structured);
    }

    private function schema(): ObjectSchema
    {
        return new ObjectSchema(
            name: 'sql_performance_analysis',
            description: 'Structured SQLite performance analysis for frontend rendering',
            properties: [
                new StringSchema('summary', 'One short paragraph with the main performance conclusion in Ukrainian'),
                new ArraySchema(
                    name: 'execution_steps',
                    description: 'Step-by-step explanation of how SQLite executes the query',
                    items: new StringSchema('execution_step', 'A single execution step')
                ),
                new ArraySchema(
                    name: 'bottlenecks',
                    description: 'Potential performance bottlenecks found in the query plan',
                    items: new ObjectSchema(
                        name: 'bottleneck',
                        description: 'A single bottleneck',
                        properties: [
                            new StringSchema('title', 'Short bottleneck title'),
                            new StringSchema('detail', 'Practical explanation of the bottleneck'),
                            new StringSchema('impact', 'Impact level: low, medium, or high'),
                        ],
                        requiredFields: ['title', 'detail', 'impact']
                    )
                ),
                new ArraySchema(
                    name: 'optimizations',
                    description: 'Concrete query or schema optimization recommendations',
                    items: new StringSchema('optimization', 'A single optimization recommendation')
                ),
                new ArraySchema(
                    name: 'index_recommendations',
                    description: 'Recommended indexes with SQL statements and expected effects',
                    items: new ObjectSchema(
                        name: 'index_recommendation',
                        description: 'A single index recommendation',
                        properties: [
                            new StringSchema('statement', 'CREATE INDEX SQL statement, or an empty string if no index is useful'),
                            new StringSchema('reason', 'Why this index helps'),
                            new StringSchema('expected_effect', 'How the EXPLAIN plan should improve'),
                        ],
                        requiredFields: ['statement', 'reason', 'expected_effect']
                    )
                ),
                new StringSchema('rewritten_query', 'Optional rewritten SQL query when a rewrite is useful, otherwise null', nullable: true),
            ],
            requiredFields: [
                'summary',
                'execution_steps',
                'bottlenecks',
                'optimizations',
                'index_recommendations',
                'rewritten_query',
            ]
        );
    }

    private function prompt(string $query, string $explainPlan): string
    {
        return <<<PROMPT
        Analyze this SQLite query and EXPLAIN QUERY PLAN output for a SQL learning app.

        Keep each item short enough for a UI card.
        Mention exact plan details such as SCAN, SEARCH, and TEMP B-TREE when relevant.
        Recommend indexes only when the plan supports that recommendation.

        SQL Query:
        {$query}

        EXPLAIN QUERY PLAN output:
        {$explainPlan}
        PROMPT;
    }

    private function normalize(?array $analysis): SqlAnalysisData
    {
        $analysis ??= [];

        return new SqlAnalysisData(
            summary: $this->stringValue($analysis['summary'] ?? 'Аналіз недоступний. Спробуйте повторити запит.'),
            executionSteps: $this->stringList($analysis['execution_steps'] ?? []),
            bottlenecks: $this->objectList($analysis['bottlenecks'] ?? [], [
                'title' => 'Вузьке місце',
                'detail' => '',
                'impact' => 'medium',
            ]),
            optimizations: $this->stringList($analysis['optimizations'] ?? []),
            indexRecommendations: $this->objectList($analysis['index_recommendations'] ?? [], [
                'statement' => '',
                'reason' => '',
                'expected_effect' => '',
            ]),
            rewrittenQuery: isset($analysis['rewritten_query'])
                ? $this->nullableStringValue($analysis['rewritten_query'])
                : null,
        );
    }

    private function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }

    private function nullableStringValue(mixed $value): ?string
    {
        $value = $this->stringValue($value);

        return $value === '' ? null : $value;
    }

    /**
     * @return array<int, string>
     */
    private function stringList(mixed $items): array
    {
        if (! is_array($items)) {
            return [];
        }

        return array_values(array_filter(
            array_map(fn (mixed $item): string => $this->stringValue($item), $items)
        ));
    }

    /**
     * @param  array<string, string>  $defaults
     * @return array<int, array<string, string>>
     */
    private function objectList(mixed $items, array $defaults): array
    {
        if (! is_array($items)) {
            return [];
        }

        return array_values(array_map(function (mixed $item) use ($defaults): array {
            $item = is_array($item) ? $item : [];

            return collect($defaults)
                ->map(fn (string $default, string $key): string => $this->stringValue($item[$key] ?? $default))
                ->toArray();
        }, $items));
    }
}
