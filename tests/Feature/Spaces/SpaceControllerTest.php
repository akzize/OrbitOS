<?php

use App\Models\Project;
use App\Models\Space;
use App\Models\Status;
use App\Models\Task;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests cannot create or view spaces', function () {
    $space = Space::factory()->create();

    $this->post(route('spaces.store'), ['name' => 'Freelance'])->assertRedirect(route('login'));
    $this->get(route('spaces.show', $space))->assertRedirect(route('login'));
});

test('a user can create a space and lands on it', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('spaces.store'), [
        'name' => 'Freelance',
        'icon' => '💼',
        'color' => 'orange',
    ]);

    $space = $user->spaces()->sole();

    $response->assertRedirect(route('spaces.show', $space));
    expect($space->only(['name', 'slug', 'icon']))->toBe(['name' => 'Freelance', 'slug' => 'freelance', 'icon' => '💼'])
        ->and($space->color->value)->toBe('orange')
        ->and($space->statuses)->not->toBeEmpty();
});

test('a space needs a name and a known color', function (array $input, string $field) {
    $this->actingAs(User::factory()->create())
        ->post(route('spaces.store'), $input)
        ->assertSessionHasErrors($field);

    expect(Space::query()->count())->toBe(0);
})->with([
    'missing name' => [['name' => ''], 'name'],
    'unknown color' => [['name' => 'Freelance', 'color' => 'neon'], 'color'],
]);

test('the space page lists the tasks and statuses of that space only', function () {
    $user = User::factory()->create();
    $space = Space::factory()->for($user)->create();
    $status = Status::factory()->for($space)->create();
    $task = Task::factory()->for($user)->for($space)->for($status)->create();
    Task::factory()->for($user)->create();
    Task::factory()->for($user)->for($space)->for($status)->create(['archived_at' => now()]);

    $this->actingAs($user)
        ->get(route('spaces.show', $space))
        ->assertInertia(fn (Assert $page) => $page
            ->component('tasks/index')
            ->where('scope.type', 'space')
            ->where('scope.space_id', $space->id)
            ->has('statuses', 1)
            ->where('statuses.0.id', $status->id)
            ->has('tasks', 1)
            ->where('tasks.0.id', $task->id));
});

test('a user cannot view the space of another user, even with the same slug', function () {
    $user = User::factory()->create();
    Space::factory()->for($user)->create(['slug' => 'mine']);
    $other = Space::factory()->create(['slug' => 'theirs']);

    $this->actingAs($user)->get(route('spaces.show', $other))->assertNotFound();
});

test('the sidebar shares the active spaces and projects of the user', function () {
    $user = User::factory()->create();
    $space = Space::factory()->for($user)->create();
    Space::factory()->for($user)->create(['archived_at' => now()]);
    Space::factory()->create();
    $project = Project::factory()->for($user)->for($space)->create();

    $this->actingAs($user)
        ->get(route('inbox'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('spaces', 1)
            ->where('spaces.0.slug', $space->slug)
            ->has('spaces.0.projects', 1)
            ->where('spaces.0.projects.0.key', $project->key));
});
