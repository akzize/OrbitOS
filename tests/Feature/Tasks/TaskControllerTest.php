<?php

use App\Enums\Priority;
use App\Enums\StatusCategory;
use App\Models\Project;
use App\Models\Space;
use App\Models\Status;
use App\Models\Task;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->space = Space::factory()->for($this->user)->create();
    $this->todo = Status::factory()->for($this->space)->create(['is_default' => true]);
    $this->project = Project::factory()->for($this->user)->for($this->space)->create(['key' => 'REP']);
});

test('guests cannot create or update tasks', function () {
    $task = Task::factory()->for($this->user)->inbox()->create(['title' => 'Original']);

    $this->post(route('tasks.store'), ['title' => 'New'])->assertRedirect(route('login'));
    $this->patch(route('tasks.update', $task), ['title' => 'Changed'])->assertRedirect(route('login'));

    expect($task->refresh()->title)->toBe('Original');
});

test('a task created without a project or space goes to the inbox', function () {
    $this->actingAs($this->user)
        ->from(route('inbox'))
        ->post(route('tasks.store'), ['title' => 'Call the client back'])
        ->assertRedirect(route('inbox'));

    $task = $this->user->tasks()->sole();

    expect($task->title)->toBe('Call the client back')
        ->and($task->space_id)->toBeNull()
        ->and($task->status_id)->toBeNull();
});

test('a task created in a project is numbered and takes the default status', function () {
    $this->actingAs($this->user)->post(route('tasks.store'), [
        'title' => 'Fix the zone relation',
        'project_id' => $this->project->id,
    ]);

    $task = $this->user->tasks()->sole();

    expect($task->identifier)->toBe('REP-1')
        ->and($task->space_id)->toBe($this->space->id)
        ->and($task->status_id)->toBe($this->todo->id);
});

test('a task created in a space has the default status and no project', function () {
    $this->actingAs($this->user)->post(route('tasks.store'), [
        'title' => 'Loose task',
        'space_id' => $this->space->id,
    ]);

    $task = $this->user->tasks()->sole();

    expect($task->space_id)->toBe($this->space->id)
        ->and($task->project_id)->toBeNull()
        ->and($task->status_id)->toBe($this->todo->id);
});

test('a task cannot be created without a title or in someone else\'s project or space', function (Closure $input, string $field) {
    $this->actingAs($this->user)
        ->post(route('tasks.store'), $input())
        ->assertSessionHasErrors($field);

    expect(Task::query()->count())->toBe(0);
})->with([
    'missing title' => [fn () => ['title' => ''], 'title'],
    'title too long' => [fn () => ['title' => str_repeat('a', 256)], 'title'],
    'project of another user' => [fn () => ['title' => 'Intruder', 'project_id' => Project::factory()->create()->id], 'project_id'],
    'space of another user' => [fn () => ['title' => 'Intruder', 'space_id' => Space::factory()->create()->id], 'space_id'],
]);

test('a user can update the title, priority and due date of a task', function () {
    $task = Task::factory()->for($this->user)->for($this->space)->create();

    $this->actingAs($this->user)->patch(route('tasks.update', $task), [
        'title' => 'Renamed',
        'priority' => 'high',
        'due_date' => '2026-11-20',
    ])->assertSessionHasNoErrors();

    $task->refresh();

    expect($task->title)->toBe('Renamed')
        ->and($task->priority)->toBe(Priority::High)
        ->and($task->due_date->toDateString())->toBe('2026-11-20');
});

test('updating one property leaves the others untouched and can clear a value', function () {
    $task = Task::factory()->for($this->user)->for($this->space)->create([
        'title' => 'Keep me',
        'priority' => Priority::Low,
        'due_date' => '2026-11-20',
    ]);

    $this->actingAs($this->user)->patch(route('tasks.update', $task), ['priority' => null]);

    $task->refresh();

    expect($task->priority)->toBeNull()
        ->and($task->title)->toBe('Keep me')
        ->and($task->due_date->toDateString())->toBe('2026-11-20');
});

test('changing the status to done stamps the completion time', function () {
    $this->freezeSecond();
    $task = Task::factory()->for($this->user)->for($this->space)->create(['status_id' => $this->todo->id]);
    $done = Status::factory()->for($this->space)->category(StatusCategory::Done)->create();

    $this->actingAs($this->user)->patch(route('tasks.update', $task), ['status_id' => $done->id]);

    expect($task->refresh()->status_id)->toBe($done->id)
        ->and($task->done_at)->toEqual(now());
});

test('moving an inbox task to a project gives it a number, the space and the default status', function () {
    $task = Task::factory()->for($this->user)->inbox()->create();

    $this->actingAs($this->user)
        ->patch(route('tasks.update', $task), ['project_id' => $this->project->id])
        ->assertSessionHasNoErrors();

    $task->refresh();

    expect($task->identifier)->toBe('REP-1')
        ->and($task->space_id)->toBe($this->space->id)
        ->and($task->status_id)->toBe($this->todo->id);
});

test('invalid task updates are rejected and change nothing', function (Closure $input, string $field) {
    $task = Task::factory()->for($this->user)->for($this->space)->create([
        'title' => 'Original',
        'status_id' => $this->todo->id,
    ]);

    $this->actingAs($this->user)
        ->patch(route('tasks.update', $task), $input())
        ->assertSessionHasErrors($field);

    expect($task->refresh()->only(['title', 'status_id', 'project_id', 'priority']))->toBe([
        'title' => 'Original',
        'status_id' => $this->todo->id,
        'project_id' => null,
        'priority' => null,
    ]);
})->with([
    'empty title' => [fn () => ['title' => ''], 'title'],
    'unknown priority' => [fn () => ['priority' => 'critical'], 'priority'],
    'malformed due date' => [fn () => ['due_date' => 'next friday'], 'due_date'],
    'status of another space' => [fn () => ['status_id' => Status::factory()->create()->id], 'status_id'],
    'project of another user' => [fn () => ['project_id' => Project::factory()->create()->id], 'project_id'],
    'status together with a move' => [
        fn () => ['status_id' => test()->todo->id, 'project_id' => test()->project->id],
        'status_id',
    ],
]);

test('a user cannot update the task of another user', function () {
    $task = Task::factory()->inbox()->create(['title' => 'Original']);

    $this->actingAs($this->user)
        ->patch(route('tasks.update', $task), ['title' => 'Hijacked'])
        ->assertNotFound();

    expect($task->refresh()->title)->toBe('Original');
});
