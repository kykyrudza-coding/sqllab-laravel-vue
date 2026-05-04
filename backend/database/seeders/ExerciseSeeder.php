<?php

namespace Database\Seeders;

use App\Modules\Exercise\Models\Exercise;
use App\Modules\Exercise\Models\Hint;
use Illuminate\Database\Seeder;

class ExerciseSeeder extends Seeder
{
    // Shared SQLite schema for all exercises
    private const SCHEMA = <<<'SQL'
        CREATE TABLE departments (
            id INTEGER PRIMARY KEY,
            name TEXT NOT NULL
        );
        CREATE TABLE employees (
            id INTEGER PRIMARY KEY,
            name TEXT NOT NULL,
            department_id INTEGER REFERENCES departments(id),
            salary INTEGER NOT NULL,
            hire_date TEXT NOT NULL
        );
        SQL;

    // 7 employees across 3 departments
    private const SEED = <<<'SQL'
        INSERT INTO departments (id, name) VALUES
            (1, 'Engineering'), (2, 'Marketing'), (3, 'HR');
        INSERT INTO employees (id, name, department_id, salary, hire_date) VALUES
            (1, 'Alice',  1, 75000, '2021-03-15'),
            (2, 'Bob',    2, 45000, '2022-07-01'),
            (3, 'Carol',  3, 52000, '2020-11-20'),
            (4, 'Dave',   1, 90000, '2019-06-10'),
            (5, 'Eve',    2, 61000, '2023-02-28'),
            (6, 'Frank',  3, 48000, '2022-09-05'),
            (7, 'Grace',  1, 67000, '2023-05-12');
        SQL;

    public function run(): void
    {
        $exercises = [

            // ─── BASIC ───────────────────────────────────────────────────────

            [
                'slug' => 'filter-by-salary',
                'title' => 'Фільтрація за зарплатою',
                'description' => 'Знайди **name** та **salary** усіх співробітників, зарплата яких перевищує 55 000. Відсортуй результат за спаданням зарплати.',
                'level' => 'basic',
                'order' => 1,
                'expected_result' => [
                    ['name' => 'Dave',  'salary' => 90000],
                    ['name' => 'Alice', 'salary' => 75000],
                    ['name' => 'Grace', 'salary' => 67000],
                    ['name' => 'Eve',   'salary' => 61000],
                ],
                'hints' => [
                    'Використай WHERE salary > ... для фільтрації.',
                    'ORDER BY salary DESC відсортує від найбільшого до найменшого.',
                    'SELECT name, salary — виводь лише потрібні стовпці.',
                ],
            ],

            [
                'slug' => 'filter-by-hire-year',
                'title' => 'Нові співробітники',
                'description' => 'Знайди **name** та **hire_date** усіх співробітників, яких найняли у **2022** році. Відсортуй за датою прийому.',
                'level' => 'basic',
                'order' => 2,
                'expected_result' => [
                    ['name' => 'Bob',   'hire_date' => '2022-07-01'],
                    ['name' => 'Frank', 'hire_date' => '2022-09-05'],
                ],
                'hints' => [
                    'Дата зберігається як текст у форматі YYYY-MM-DD.',
                    "LIKE '2022%' знайде всі рядки, що починаються з 2022.",
                    'ORDER BY hire_date відсортує за датою прийому.',
                ],
            ],

            [
                'slug' => 'distinct-departments',
                'title' => 'Унікальні відділи',
                'description' => 'Виведи список унікальних значень **department_id** серед усіх співробітників. Відсортуй за зростанням.',
                'level' => 'basic',
                'order' => 3,
                'expected_result' => [
                    ['department_id' => 1],
                    ['department_id' => 2],
                    ['department_id' => 3],
                ],
                'hints' => [
                    'DISTINCT прибирає дублікати з результату.',
                    'SELECT DISTINCT column — синтаксис для отримання унікальних значень.',
                ],
            ],

            // ─── INTERMEDIATE ────────────────────────────────────────────────

            [
                'slug' => 'join-departments',
                'title' => 'JOIN — відділ кожного співробітника',
                'description' => 'Виведи **name** кожного співробітника разом із назвою його відділу (`department`). Відсортуй за іменем співробітника.',
                'level' => 'intermediate',
                'order' => 4,
                'expected_result' => [
                    ['name' => 'Alice', 'department' => 'Engineering'],
                    ['name' => 'Bob',   'department' => 'Marketing'],
                    ['name' => 'Carol', 'department' => 'HR'],
                    ['name' => 'Dave',  'department' => 'Engineering'],
                    ['name' => 'Eve',   'department' => 'Marketing'],
                    ['name' => 'Frank', 'department' => 'HR'],
                    ['name' => 'Grace', 'department' => 'Engineering'],
                ],
                'hints' => [
                    'Потрібно з\'єднати таблиці employees і departments.',
                    'JOIN ... ON e.department_id = d.id — умова з\'єднання.',
                    'Використай аліас: d.name AS department.',
                ],
            ],

            [
                'slug' => 'count-per-department',
                'title' => 'GROUP BY — кількість у відділах',
                'description' => 'Порахуй кількість співробітників у кожному відділі. Виведи **department** (назву) та **total** (кількість). Відсортуй за спаданням кількості.',
                'level' => 'intermediate',
                'order' => 5,
                'expected_result' => [
                    ['department' => 'Engineering', 'total' => 3],
                    ['department' => 'Marketing',   'total' => 2],
                    ['department' => 'HR',          'total' => 2],
                ],
                'hints' => [
                    'GROUP BY d.id групує рядки за відділом.',
                    'COUNT(e.id) підраховує співробітників у кожній групі.',
                    'Використай LEFT JOIN, щоб відділи без співробітників теж потрапили до результату.',
                ],
            ],

            // ─── ADVANCED ────────────────────────────────────────────────────

            [
                'slug' => 'having-salary-fund',
                'title' => 'HAVING — фільтрація груп',
                'description' => 'Знайди відділи, де **сумарний фонд зарплат** перевищує 100 000. Виведи **department** та **total_salary**. Відсортуй за спаданням суми.',
                'level' => 'advanced',
                'order' => 6,
                'expected_result' => [
                    ['department' => 'Engineering', 'total_salary' => 232000],
                    ['department' => 'Marketing',   'total_salary' => 106000],
                ],
                'hints' => [
                    'SUM(e.salary) обраховує загальну зарплату по групі.',
                    'HAVING фільтрує вже агреговані рядки — на відміну від WHERE.',
                    'HAVING SUM(e.salary) > 100000 залишить лише потрібні відділи.',
                    'Аліас total_salary можна використати в ORDER BY.',
                ],
            ],

            [
                'slug' => 'subquery-above-average',
                'title' => 'Підзапит — вище середньої',
                'description' => 'Знайди **name** та **salary** співробітників, зарплата яких перевищує **середню зарплату по компанії**. Відсортуй за спаданням зарплати.',
                'level' => 'advanced',
                'order' => 7,
                'expected_result' => [
                    ['name' => 'Dave',  'salary' => 90000],
                    ['name' => 'Alice', 'salary' => 75000],
                    ['name' => 'Grace', 'salary' => 67000],
                ],
                'hints' => [
                    'Середнє значення: SELECT AVG(salary) FROM employees.',
                    'Підзапит можна використати прямо у WHERE: WHERE salary > (SELECT AVG(...)).',
                    'Середня зарплата по компанії — ~62 571. Хто вище?',
                ],
            ],
        ];

        foreach ($exercises as $data) {
            $hints = $data['hints'];
            unset($data['hints']);

            $exercise = Exercise::query()->create([
                ...$data,
                'schema_sql' => self::SCHEMA,
                'seed_sql' => self::SEED,
                'is_active' => true,
            ]);

            foreach ($hints as $i => $text) {
                Hint::query()->create([
                    'exercise_id' => $exercise->id,
                    'text' => $text,
                    'order' => $i + 1,
                ]);
            }
        }
    }
}
