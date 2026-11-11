<?php

use App\Actions\Spaces\CreateSpace;
use App\Actions\Tasks\CreateTask;
use App\Enums\StatusCategory;
use App\Models\Project;
use App\Models\Space;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->space = app(CreateSpace::class)->handle($this->user, ['name' => 'Day Job']);
});

test('tasks in a project are numbered in sequence and start in the default status', function () {
    $project = Project::factory()->for($this->user)->for($this->space)->create(['key' => 'REP']);

    $first = app(CreateTask::class)->handle($this->user, ['title' => 'First'], $project);
    $second = app(CreateTask::class)->handle($this->user, ['title' => 'Second'], $project);

    expect($first->identifier)->toBe('REP-1')
        ->and($second->identifier)->toBe('REP-2')
        ->and($first->space_id)->toBe($this->space->id)
        ->and($first->status->category)->toBe(StatusCategory::Todo)
        ->and($project->refresh()->next_task_number)->toBe(3);
});

test('each project has its own number sequence', function () {
    $projects = Project::factory()->count(2)->for($this->user)->for($this->space)->create();

    app(CreateTask::class)->handle($this->user, ['title' => 'In the first project'], $projects[0]);
    $task = app(CreateTask::class)->handle($this->user, ['title' => 'In the second project'], $projects[1]);

    expect($task->number)->toBe(1);
});

test('a task in a space without a project has a status but no number', function () {
    $task = app(CreateTask::class)->handle($this->user, ['title' => 'Loose task'], space: $this->space);

    expect($task->number)->toBeNull()
        ->and($task->identifier)->toBeNull()
        ->and($task->status->category)->toBe(StatusCategory::Todo);
});

test('a task without a project or space lands in the inbox', function () {
    $task = app(CreateTask::class)->handle($this->user, ['title' => 'Call the client back']);

    expect($task->space_id)->toBeNull()
        ->and($task->project_id)->toBeNull()
        ->and($task->status_id)->toBeNull()
        ->and($task->priority)->toBeNull();
});

test('new tasks are positioned after the existing ones', function () {
    $first = app(CreateTask::class)->handle($this->user, ['title' => 'First']);
    $second = app(CreateTask::class)->handle($this->user, ['title' => 'Second']);

    expect($second->position)->toBeGreaterThan($first->position);
});

test('a task cannot be created in a project of another user', function () {
    $project = Project::factory()->create();

    app(CreateTask::class)->handle($this->user, ['title' => 'Intruder'], $project);
})->throws(InvalidArgumentException::class);

test('a task cannot be created in a space of another user', function () {
    $space = Space::factory()->create();

    app(CreateTask::class)->handle($this->user, ['title' => 'Intruder'], space: $space);
})->throws(InvalidArgumentException::class);

test('a task cannot be created with a project that is outside the given space', function () {
    $project = Project::factory()->for($this->user)->create();

    app(CreateTask::class)->handle($this->user, ['title' => 'Mismatch'], $project, $this->space);
})->throws(InvalidArgumentException::class);
