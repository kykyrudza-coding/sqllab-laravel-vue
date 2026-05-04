<?php

namespace App\Modules\Sandbox\Services;

use App\Modules\Exercise\Models\Exercise;
use App\Modules\Sandbox\DTO\QueryResultData;
use InvalidArgumentException;
use PDO;
use PDOException;

readonly class QueryRunner
{
    public function __construct(
        private QueryValidator $validator
    ) {}

    public function run(Exercise $exercise, string $query): QueryResultData
    {
        $this->validator->validate($query);

        try {
            $dbPath = $this->sandboxPath($exercise->id);
            $this->ensureSandbox($dbPath, $exercise);

            $pdo = new PDO('sqlite:'.$dbPath);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $pdo->prepare($query);
            $stmt->execute();
        } catch (PDOException $e) {
            throw new InvalidArgumentException($this->sqliteErrorMessage($e), 0, $e);
        }

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $columns = $rows ? array_keys($rows[0]) : [];

        $hasExpectedAnswer = $exercise->expected_result !== null;
        $isCorrect = $hasExpectedAnswer && $this->checkAnswer($rows, $exercise->expected_result);

        return new QueryResultData(
            rows: $rows,
            columns: $columns,
            isCorrect: $isCorrect,
            message: match (true) {
                ! $hasExpectedAnswer => 'Query executed. This task has no expected answer yet.',
                $isCorrect => 'Correct!',
                default => 'Result does not match the expected answer.',
            },
        );
    }

    public function explain(Exercise $exercise, string $query): string
    {
        $this->validator->validate($query);

        try {
            $dbPath = $this->sandboxPath($exercise->id);
            $this->ensureSandbox($dbPath, $exercise);

            $pdo = new PDO('sqlite:'.$dbPath);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $pdo->prepare('EXPLAIN QUERY PLAN '.$query);
            $stmt->execute();
        } catch (PDOException $e) {
            throw new InvalidArgumentException($this->sqliteErrorMessage($e), 0, $e);
        }

        $plan = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return json_encode($plan, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    private function sandboxPath(int $exerciseId): string
    {
        $dir = storage_path('app/sandbox');

        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        return $dir.'/exercise_'.$exerciseId.'.sqlite';
    }

    private function ensureSandbox(string $path, Exercise $exercise): void
    {
        if (file_exists($path)) {
            return;
        }

        $pdo = new PDO('sqlite:'.$path);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        if ($exercise->schema_sql) {
            $pdo->exec($exercise->schema_sql);
        }

        if ($exercise->seed_sql) {
            $pdo->exec($exercise->seed_sql);
        }
    }

    private function checkAnswer(array $actual, ?array $expected): bool
    {
        if ($expected === null) {
            return false;
        }

        // normalize: sort both sets to compare order-independently
        $normalize = static fn (array $rows) => array_map(
            static fn ($r) => array_map('strval', $r),
            $rows
        );

        $actualNorm = $normalize($actual);
        $expectedNorm = $normalize($expected);

        sort($actualNorm);
        sort($expectedNorm);

        return $actualNorm === $expectedNorm;
    }

    private function sqliteErrorMessage(PDOException $e): string
    {
        $message = $e->getMessage();

        if (str_contains($message, 'incomplete input')) {
            return 'SQL-запит неповний. Завершіть SELECT-запит перед запуском або AI-аналізом.';
        }

        return 'SQLite не може виконати цей SQL-запит: '.$message;
    }
}
