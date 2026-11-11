<?php

namespace App\Actions\Tasks;

use App\Enums\StatusCategory;
use App\Models\Status;
use App\Models\Task;
use InvalidArgumentException;

class UpdateTaskStatus
{
    /**
     * Move the task to a status of its space and apply the side effects of the new category:
     * entering "done" stamps done_at, leaving it clears done_at, and the first move into
     * "in progress" stamps started_at.
     *
     * @throws InvalidArgumentException when the status belongs to another space
     */
    public function handle(Task $task, Status $status): Task
    {
        if ($status->space_id !== $task->space_id) {
            throw new InvalidArgumentException('The status does not belong to the space of the task.');
        }

        $task->status()->associate($status);

        if ($status->category === StatusCategory::Done) {
            $task->done_at ??= now();
        } else {
            $task->done_at = null;
        }

        if ($status->category === StatusCategory::InProgress) {
            $task->started_at ??= now();
        }

        $task->save();

        return $task;
    }
}
