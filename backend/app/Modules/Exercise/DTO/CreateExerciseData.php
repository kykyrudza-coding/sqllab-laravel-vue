<?php

namespace App\Modules\Exercise\DTO;

final readonly class CreateExerciseData
{
    /**
     * @param  array<int, array<string, mixed>>|null  $expectedResult
     * @param  array<int, string>  $hints
     */
    public function __construct(
        public string $title,
        public string $description,
        public string $level,
        public string $schemaSql,
        public ?string $seedSql,
        public ?array $expectedResult,
        public array $hints,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            title: $data['title'],
            description: $data['description'],
            level: $data['level'],
            schemaSql: $data['schema_sql'],
            seedSql: $data['seed_sql'] ?? null,
            expectedResult: $data['expected_result'] ?? null,
            hints: array_values($data['hints'] ?? []),
        );
    }

    public function toModelAttributes(): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'level' => $this->level,
            'schema_sql' => $this->schemaSql,
            'seed_sql' => $this->seedSql,
            'expected_result' => $this->expectedResult,
        ];
    }
}
