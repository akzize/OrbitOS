<?php

namespace App\Http\Controllers;

use App\Actions\Tasks\CreateTask;
use App\Actions\Tasks\MoveTaskToProject;
use App\Actions\Tasks\UpdateTaskStatus;
use App\Http\Requests\Tasks\StoreTaskRequest;
use App\Http\Requests\Tasks\UpdateTaskRequest;
use App\Models\Project;
use App\Models\Space;
use App\Models\Status;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;

class TaskController extends Controller
{
    /**
     * Create a task in a project, in a space, or in the Inbox when neither is given.
     */
    public function store(StoreTaskRequest $request, CreateTask $createTask): RedirectResponse
    {
        $createTask->handle(
            $request->user(),
            $request->safe()->only('title'),
            $request->user()->projects()->firstWhere('id', $request->validated('project_id')),
            $request->user()->spaces()->firstWhere('id', $request->validated('space_id')),
        );

        return back();
    }

    /**
     * Update the properties of a task that were sent.
     */
    public function update(
        UpdateTaskRequest $request,
        Task $task,
        UpdateTaskStatus $updateTaskStatus,
        MoveTaskToProject $moveTaskToProject,
    ): RedirectResponse {
        $task->update($request->safe()->only(['title', 'priority', 'due_date']));

        if ($request->has('status_id')) {
            $updateTaskStatus->handle($task, Status::query()->whereKey($request->validated('status_id'))->firstOrFail());
        }

        if ($request->has('project_id')) {
            $moveTaskToProject->handle($task, Project::query()->whereKey($request->validated('project_id'))->firstOrFail());
        }

        return back();
    }
}
