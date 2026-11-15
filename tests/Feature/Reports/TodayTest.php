<?php

use App\Enums\StatusCategory;
use App\Models\Task;
use App\Models\TaskFocus;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page', function () {
    $this->get(route('today'))->assertRedirect(route('login'));
});

test('today groups focus, overdue, due today and in-progress tasks', function () {
    $this->travelTo('2026-11-15 10:00:00');
    $user = User::factory()->create();
    $focus = Task::factory()->for($user)->create();
    TaskFocus::factory()->for($focus)->create(['date' => '2026-11-15']);
    $overdue = Task::factory()->for($user)->create(['due_date' => '2026-11-14']);
    $dueToday = Task::factory()->for($user)->create(['due_date' => '2026-11-15']);
    $inProgress = Task::factory()->for($user)->withStatus(StatusCategory::InProgress)->create();

    $this->actingAs($user)
        ->get(route('today'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('today')
            ->where('date', '2026-11-15')
            ->has('sections', 4)
            ->where('sections.0.key', 'focus')
            ->has('sections.0.tasks', 1)
            ->where('sections.0.tasks.0.id', $focus->id)
            ->where('sections.1.key', 'overdue')
            ->has('sections.1.tasks', 1)
            ->where('sections.1.tasks.0.id', $overdue->id)
            ->where('sections.2.key', 'due_today')
            ->has('sections.2.tasks', 1)
            ->where('sections.2.tasks.0.id', $dueToday->id)
            ->where('sections.3.key', 'in_progress')
            ->has('sections.3.tasks', 1)
            ->where('sections.3.tasks.0.id', $inProgress->id));
});

test('today leaves out a task that needs no attention', function (array $attributes) {
    $this->travelTo('2026-11-15 10:00:00');
    $user = User::factory()->create();
    Task::factory()->for($user)->create($attributes);

    $this->actingAs($user)
        ->get(route('today'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('sections.0.tasks', 0)
            ->has('sections.1.tasks', 0)
            ->has('sections.2.tasks', 0)
            ->has('sections.3.tasks', 0));
})->with([
    'no due date and not started' => [[]],
    'due in the future' => [['due_date' => '2026-11-16']],
    'done' => [['due_date' => '2026-11-15', 'done_at' => '2026-11-15 09:00:00']],
    'archived' => [['due_date' => '2026-11-14', 'archived_at' => '2026-11-15 09:00:00']],
]);

test('today leaves out an overdue task that was cancelled', function () {
    $this->travelTo('2026-11-15 10:00:00');
    $user = User::factory()->create();
    Task::factory()->for($user)->withStatus(StatusCategory::Cancelled)->create(['due_date' => '2026-11-14']);

    $this->actingAs($user)
        ->get(route('today'))
        ->assertInertia(fn (Assert $page) => $page->has('sections.1.tasks', 0));
});

test('a focus task is listed once, under focus, even when it is overdue and done', function () {
    $this->travelTo('2026-11-15 10:00:00');
    $user = User::factory()->create();
    $task = Task::factory()->for($user)->create(['due_date' => '2026-11-14', 'done_at' => '2026-11-15 09:00:00']);
    TaskFocus::factory()->for($task)->create(['date' => '2026-11-15']);

    $this->actingAs($user)
        ->get(route('today'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('sections.0.tasks', 1)
            ->where('sections.0.tasks.0.id', $task->id)
            ->where('sections.0.tasks.0.is_focus', true)
            ->has('sections.1.tasks', 0));
});

test('a focus of another day is not a focus today', function () {
    $this->travelTo('2026-11-15 10:00:00');
    $user = User::factory()->create();
    $task = Task::factory()->for($user)->create();
    TaskFocus::factory()->for($task)->create(['date' => '2026-11-14']);

    $this->actingAs($user)
        ->get(route('today'))
        ->assertInertia(fn (Assert $page) => $page->has('sections.0.tasks', 0));
});

test('today shows only the user\'s own tasks and statuses', function () {
    $this->travelTo('2026-11-15 10:00:00');
    $user = User::factory()->create();
    $ownTask = Task::factory()->for($user)->create(['due_date' => '2026-11-14']);
    Task::factory()->create(['due_date' => '2026-11-14']);

    $this->actingAs($user)
        ->get(route('today'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('sections.1.tasks', 1)
            ->where('sections.1.tasks.0.id', $ownTask->id)
            ->has('statuses', 1)
            ->where('statuses.0.id', $ownTask->status_id));
});

test('today is the current day where the user lives', function () {
    $this->travelTo('2026-11-15 20:00:00');
    $user = User::factory()->create(['timezone' => 'Asia/Tokyo']);
    $dueToday = Task::factory()->for($user)->create(['due_date' => '2026-11-16']);

    $this->actingAs($user)
        ->get(route('today'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('date', '2026-11-16')
            ->has('sections.2.tasks', 1)
            ->where('sections.2.tasks.0.id', $dueToday->id));
});

test('opening today creates the report of the day only once', function () {
    $this->travelTo('2026-11-15 10:00:00');
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('today'))->assertOk();
    $this->actingAs($user)->get(route('today'))->assertOk();

    expect($user->dailyReports()->pluck('date')->all())->toBe(['2026-11-15']);
});
