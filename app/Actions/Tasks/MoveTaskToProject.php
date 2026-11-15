<?php

namespace App\Actions\Tasks;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class MoveTaskToProject
{
    /**
     * Move the task into a project. It takes the next number of that project, and when the
     * project is in another space (or the task came from the Inbox) it restarts in that
     * space's default status, because statuses belong to a space.
     *
     * @throws InvalidArgumentException when the project belongs to another user
     */
    public function handle(Task $task, Project $project): Task
    {
        if ($project->user_id !== $task->user_id) {
            throw new InvalidArgumentException('The project does not belong to the owner of the task.');
        }

        if ($task->project_id === $project->id) {
            return $task;
        }

        return DB::transaction(function () use ($task, $project): Task {
            if ($task->space_id !== $project->space_id) {
                $task->space()->associate($project->space);
                $task->status()->associate($project->space->statuses()->where('is_default', true)->first());
                $task->done_at = null;
            }

            $task->project()->associate($project);
            $task->number = $project->takeNextTaskNumber();
            $task->save();

            return $task;
        });
    }
}
