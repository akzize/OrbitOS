<?php

namespace App\Actions\Reports;

use App\Enums\DayStatus;
use App\Models\Task;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;

class SummarizeDay
{
    /**
     * Compute the task sections of a user's day ("Y-m-d", in the user's timezone) from the
     * tasks themselves: which were a focus, which were completed and which were created.
     * Nothing here is stored on the report, so it can never go stale.
     *
     * @return array{focus: Collection<int, Task>, done: Collection<int, Task>, created: Collection<int, Task>, status: DayStatus}
     */
    public function handle(User $user, string $date): array
    {
        $start = CarbonImmutable::parse($date, $user->timezone)->startOfDay();
        $bounds = [$start->utc(), $start->addDay()->utc()];
        $today = $user->today();

        $within = fn (string $column) => $user->tasks()
            ->listed($today)
            ->where($column, '>=', $bounds[0])
            ->where($column, '<', $bounds[1])
            ->get();

        $focus = $user->tasks()->listed($today)->focusedOn($date)->get();
        $done = $within('done_at');
        $created = $within('created_at');

        return [
            'focus' => $focus,
            'done' => $done,
            'created' => $created,
            'status' => match (true) {
                $focus->isNotEmpty() && $focus->every(fn (Task $task): bool => $task->done_at !== null) => DayStatus::AllFocusDone,
                $done->isNotEmpty() => DayStatus::InProgress,
                $focus->isNotEmpty() || $created->isNotEmpty() => DayStatus::NothingClosed,
                default => DayStatus::Empty,
            },
        ];
    }
}
