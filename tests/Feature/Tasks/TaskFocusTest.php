<?php

use App\Models\Task;
use App\Models\TaskFocus;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests cannot toggle the focus of a task', function () {
    $task = Task::factory()->inbox()->create();

    $this->post(route('tasks.focus', $task))->assertRedirect(route('login'));

    expect($task->focuses()->exists())->toBeFalse();
});

test('toggling focus marks the task as a focus of the current day where the user lives', function () {
    $this->travelTo('2026-11-15 20:00:00');
    $user = User::factory()->create(['timezone' => 'Asia/Tokyo']);
    $task = Task::factory()->for($user)->inbox()->create();

    $this->actingAs($user)
        ->from(route('inbox'))
        ->post(route('tasks.focus', $task))
        ->assertRedirect(route('inbox'));

    expect($task->focuses()->pluck('date')->all())->toBe(['2026-11-16']);
});

test('toggling focus again removes today\'s focus and keeps the other days', function () {
    $this->travelTo('2026-11-15 10:00:00');
    $user = User::factory()->create();
    $task = Task::factory()->for($user)->inbox()->create();
    TaskFocus::factory()->for($task)->create(['date' => '2026-11-14']);
    TaskFocus::factory()->for($task)->create(['date' => '2026-11-15']);

    $this->actingAs($user)->post(route('tasks.focus', $task));

    expect($task->focuses()->pluck('date')->all())->toBe(['2026-11-14']);
});

test('a user cannot focus a task of another user', function () {
    $task = Task::factory()->inbox()->create();

    $this->actingAs(User::factory()->create())
        ->post(route('tasks.focus', $task))
        ->assertNotFound();

    expect($task->focuses()->exists())->toBeFalse();
});

test('task lists flag only the tasks that are a focus today', function () {
    $this->travelTo('2026-11-15 10:00:00');
    $user = User::factory()->create();
    $focusedToday = Task::factory()->for($user)->inbox()->create(['position' => 1]);
    $focusedYesterday = Task::factory()->for($user)->inbox()->create(['position' => 2]);
    TaskFocus::factory()->for($focusedToday)->create(['date' => '2026-11-15']);
    TaskFocus::factory()->for($focusedYesterday)->create(['date' => '2026-11-14']);

    $this->actingAs($user)
        ->get(route('inbox'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('tasks.0.is_focus', true)
            ->where('tasks.1.is_focus', false));
});
