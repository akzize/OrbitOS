<?php

use App\Actions\Tasks\MoveTaskToProject;
use App\Enums\StatusCategory;
use App\Models\Project;
use App\Models\Space;
use App\Models\Status;
use App\Models\Task;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->space = Space::factory()->for($this->user)->create();
    $this->project = Project::factory()->for($this->user)->for($this->space)->create(['key' => 'REP']);
});

test('moving within the same space keeps the status and takes a number from the new project', function () {
    $done = Status::factory()->for($this->space)->category(StatusCategory::Done)->create();
    $other = Project::factory()->for($this->user)->for($this->space)->create(['key' => 'PERF', 'next_task_number' => 5]);
    $task = Task::factory()->for($this->user)->for($this->space)->for($this->project)->create([
        'number' => 1,
        'status_id' => $done->id,
        'done_at' => now(),
    ]);

    app(MoveTaskToProject::class)->handle($task, $other);

    expect($task->refresh()->identifier)->toBe('PERF-5')
        ->and($task->status_id)->toBe($done->id)
        ->and($task->done_at)->not->toBeNull()
        ->and($other->refresh()->next_task_number)->toBe(6);
});

test('moving to another space restarts the task in that space\'s default status', function () {
    $otherSpace = Space::factory()->for($this->user)->create();
    $default = Status::factory()->for($otherSpace)->create(['is_default' => true]);
    $otherProject = Project::factory()->for($this->user)->for($otherSpace)->create();
    $task = Task::factory()->for($this->user)->for($this->space)->create(['done_at' => now()]);

    app(MoveTaskToProject::class)->handle($task, $otherProject);

    expect($task->refresh()->space_id)->toBe($otherSpace->id)
        ->and($task->status_id)->toBe($default->id)
        ->and($task->done_at)->toBeNull();
});

test('moving a task to the project it is already in keeps its number', function () {
    $task = Task::factory()->for($this->user)->for($this->space)->for($this->project)->create(['number' => 1]);

    app(MoveTaskToProject::class)->handle($task, $this->project);

    expect($task->refresh()->number)->toBe(1)
        ->and($this->project->refresh()->next_task_number)->toBe(1);
});

test('a task cannot be moved to the project of another user', function () {
    $task = Task::factory()->for($this->user)->inbox()->create();

    app(MoveTaskToProject::class)->handle($task, Project::factory()->create());
})->throws(InvalidArgumentException::class);
