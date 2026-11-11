<?php

use App\Actions\Tasks\UpdateTaskStatus;
use App\Enums\StatusCategory;
use App\Models\Status;
use App\Models\Task;

beforeEach(function () {
    $this->freezeSecond();
    $this->task = Task::factory()->create();
    $this->status = fn (StatusCategory $category): Status => Status::factory()
        ->category($category)
        ->create(['space_id' => $this->task->space_id]);
});

test('moving a task to done stamps the completion time', function () {
    $task = app(UpdateTaskStatus::class)->handle($this->task, ($this->status)(StatusCategory::Done));

    expect($task->refresh()->done_at)->toEqual(now())
        ->and($task->status->category)->toBe(StatusCategory::Done);
});

test('moving a done task between done statuses keeps the original completion time', function () {
    app(UpdateTaskStatus::class)->handle($this->task, ($this->status)(StatusCategory::Done));
    $completedAt = now();

    $this->travel(2)->days();
    app(UpdateTaskStatus::class)->handle($this->task, ($this->status)(StatusCategory::Done));

    expect($this->task->refresh()->done_at)->toEqual($completedAt);
});

test('reopening a done task clears the completion time', function () {
    app(UpdateTaskStatus::class)->handle($this->task, ($this->status)(StatusCategory::Done));

    app(UpdateTaskStatus::class)->handle($this->task, ($this->status)(StatusCategory::Todo));

    expect($this->task->refresh()->done_at)->toBeNull();
});

test('only the first move into in progress stamps the start time', function () {
    $inProgress = ($this->status)(StatusCategory::InProgress);
    app(UpdateTaskStatus::class)->handle($this->task, $inProgress);
    $startedAt = now();

    $this->travel(1)->days();
    app(UpdateTaskStatus::class)->handle($this->task, ($this->status)(StatusCategory::Waiting));
    app(UpdateTaskStatus::class)->handle($this->task, $inProgress);

    expect($this->task->refresh()->started_at)->toEqual($startedAt);
});

test('a task cannot take a status from another space', function () {
    $foreignStatus = Status::factory()->create();

    app(UpdateTaskStatus::class)->handle($this->task, $foreignStatus);
})->throws(InvalidArgumentException::class);
