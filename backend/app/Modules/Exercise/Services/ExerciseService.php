<?php

namespace App\Modules\Exercise\Services;

use App\Models\User;
use App\Modules\Exercise\DTO\CreateExerciseData;
use App\Modules\Exercise\Models\Exercise;
use App\Modules\Exercise\Models\Hint;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class ExerciseService
{
    public function list(?string $level = null): Collection
    {
        return Exercise::query()
            ->where('is_active', true)
            ->when($level, fn ($q) => $q->where('level', $level))
            ->orderBy('order')
            ->latest('created_at')
            ->with(['hints', 'author'])
            ->get();
    }

    public function createForUser(User $user, CreateExerciseData $data): Exercise
    {
        $level = $data->level;
        $nextOrder = (int) Exercise::query()->where('level', $level)->max('order') + 1;
        $slug = $this->uniqueSlug($data->title);

        $exercise = Exercise::query()->create([
            ...$data->toModelAttributes(),
            'user_id' => $user->id,
            'slug' => $slug,
            'order' => $nextOrder,
            'is_active' => true,
        ]);

        foreach (array_values(array_filter($data->hints)) as $index => $text) {
            Hint::query()->create([
                'exercise_id' => $exercise->id,
                'text' => $text,
                'order' => $index + 1,
            ]);
        }

        return $exercise->load(['hints', 'author']);
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'exercise';
        $slug = $base;
        $counter = 2;

        while (Exercise::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
