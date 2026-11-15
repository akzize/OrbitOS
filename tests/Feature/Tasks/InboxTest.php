<?php

use App\Models\Task;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page', function () {
    $this->get(route('inbox'))->assertRedirect(route('login'));
});

test('the inbox lists only the user\'s own tasks that have no space', function () {
    $user = User::factory()->create();
    $inboxTask = Task::factory()->for($user)->inbox()->create();
    Task::factory()->for($user)->create();
    Task::factory()->inbox()->create();

    $this->actingAs($user)
        ->get(route('inbox'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('tasks/index')
            ->where('scope.type', 'inbox')
            ->has('statuses', 0)
            ->has('tasks', 1)
            ->where('tasks.0.id', $inboxTask->id));
});

test('open tasks are listed before done ones, in manual order', function () {
    $user = User::factory()->create();
    $done = Task::factory()->for($user)->inbox()->create(['position' => 1, 'done_at' => now()]);
    $second = Task::factory()->for($user)->inbox()->create(['position' => 3]);
    $first = Task::factory()->for($user)->inbox()->create(['position' => 2]);

    $this->actingAs($user)
        ->get(route('inbox'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('tasks.0.id', $first->id)
            ->where('tasks.1.id', $second->id)
            ->where('tasks.2.id', $done->id));
});
