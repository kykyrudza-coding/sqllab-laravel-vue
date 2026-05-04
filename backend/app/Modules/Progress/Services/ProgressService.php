<?php

namespace App\Modules\Progress\Services;

use App\Models\User;
use App\Modules\Progress\DTO\ProgressStatsData;
use App\Modules\Progress\Models\UserProgress;
use Illuminate\Database\Eloquent\Collection;

class ProgressService
{
    public function forUser(User $user): Collection
    {
        return UserProgress::query()
            ->where('user_id', $user->id)
            ->get();
    }

    public function statsForUser(User $user): ProgressStatsData
    {
        $rows = UserProgress::query()
            ->where('user_id', $user->id)
            ->get();

        return new ProgressStatsData(
            totalCompleted: $rows->where('status', 'completed')->count(),
            totalAttempted: $rows->count(),
        );
    }

    public function recordAttempt(User $user, int $exerciseId, bool $correct): UserProgress
    {
        $progress = UserProgress::query()
            ->firstOrNew([
                'user_id' => $user->id,
                'exercise_id' => $exerciseId,
            ]);

        $progress->attempts_count = ($progress->attempts_count ?? 0) + 1;

        if ($correct && $progress->status !== 'completed') {
            $progress->status = 'completed';
            $progress->completed_at = now();
        } elseif (! $progress->exists) {
            $progress->status = 'in_progress';
        }

        $progress->save();

        return $progress;
    }
}
