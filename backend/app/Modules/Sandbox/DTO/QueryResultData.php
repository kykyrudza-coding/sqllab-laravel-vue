<?php

namespace App\Modules\Sandbox\DTO;

final readonly class QueryResultData
{
    /**
     * @param  array<int, array<string, mixed>>  $rows
     * @param  array<int, string>  $columns
     */
    public function __construct(
        public array $rows,
        public array $columns,
        public bool $isCorrect,
        public string $message,
    ) {}

    public function toArray(): array
    {
        return [
            'rows' => $this->rows,
            'columns' => $this->columns,
            'is_correct' => $this->isCorrect,
            'message' => $this->message,
        ];
    }
}
