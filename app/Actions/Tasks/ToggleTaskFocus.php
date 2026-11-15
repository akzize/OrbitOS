<?php

namespace App\Actions\Tasks;

use App\Models\Task;

class ToggleTaskFocus
{
    /**
     * Mark the task as a focus of the given day ("Y-m-d"), or remove the mark if it has one.
     *
     * @return bool whether the task is now a focus of that day
     */
    public function handle(Task $task, string $date): bool
    {
        $removed = $task->focuses()->where('date', $date)->delete();

        if ($removed > 0) {
            return false;
        }

        $task->focuses()->create(['date' => $date]);

        return true;
    }
}
