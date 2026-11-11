<?php

namespace App\Actions\Tasks;

use App\Models\Project;
use App\Models\Space;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CreateTask
{
    /**
     * Create a task for the user.
     *
     * With a project, the task joins the project's space and takes the next number in the
     * project's sequence. With only a space, it has no number. With neither, it lands in
     * the Inbox without a status.
     *
     * @param  array{title: string, priority?: string|null, start_date?: string|null, due_date?: string|null, estimate_minutes?: int|null, next_action?: string|null}  $attributes
     *
     * @throws InvalidArgumentException when the project or space belongs to someone else, or the project is not in the given space
     */
    public function handle(User $user, array $attributes, ?Project $project = null, ?Space $space = null): Task
    {
        if ($project !== null && $project->user_id !== $user->id) {
            throw new InvalidArgumentException('The project does not belong to the user.');
        }

        if ($project !== null && $space !== null && $project->space_id !== $space->id) {
            throw new InvalidArgumentException('The project is not in the given space.');
        }

        $space ??= $project?->space;

        if ($space !== null && $space->user_id !== $user->id) {
            throw new InvalidArgumentException('The space does not belong to the user.');
        }

        return DB::transaction(function () use ($user, $attributes, $project, $space): Task {
            $task = new Task($attributes);
            $task->user()->associate($user);
            $task->space()->associate($space);
            $task->status()->associate($space?->statuses()->where('is_default', true)->first());
            $task->position = (float) $user->tasks()->max('position') + 1;

            if ($project !== null) {
                $task->project()->associate($project);
                $task->number = $this->nextNumber($project);
            }

            $task->save();

            return $task;
        });
    }

    /**
     * Take the next task number of the project, locking the row so two tasks never share one.
     */
    private function nextNumber(Project $project): int
    {
        $number = (int) Project::query()->whereKey($project->id)->lockForUpdate()->value('next_task_number');

        Project::query()->whereKey($project->id)->update(['next_task_number' => $number + 1]);

        return $number;
    }
}
