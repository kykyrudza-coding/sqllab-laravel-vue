<?php

namespace App\Modules\Exercise\Http\Requests;

use App\Modules\Exercise\DTO\CreateExerciseData;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateExerciseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:3000'],
            'level' => ['required', Rule::in(['basic', 'intermediate', 'advanced'])],
            'schema_sql' => ['required', 'string', 'max:20000'],
            'seed_sql' => ['nullable', 'string', 'max:20000'],
            'expected_result' => ['nullable', 'array'],
            'hints' => ['nullable', 'array', 'max:6'],
            'hints.*' => ['required', 'string', 'max:500'],
        ];
    }

    public function toDto(): CreateExerciseData
    {
        return CreateExerciseData::fromArray($this->validated());
    }
}
