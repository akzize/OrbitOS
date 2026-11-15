<?php

use App\Models\Project;
use App\Models\Space;
use App\Models\Task;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->space = Space::factory()->for($this->user)->create();
});

test('guests cannot create or view projects', function () {
    $project = Project::factory()->for($this->user)->for($this->space)->create();

    $this->post(route('projects.store', $this->space), ['name' => 'Site', 'key' => 'SITE'])
        ->assertRedirect(route('login'));
    $this->get(route('projects.show', $project))->assertRedirect(route('login'));
});

test('a user can create a project in their space and lands on it', function () {
    $response = $this->actingAs($this->user)->post(route('projects.store', $this->space), [
        'name' => 'Repression dashboard',
        'key' => ' rep ',
    ]);

    $project = $this->user->projects()->sole();

    $response->assertRedirect(route('projects.show', $project));
    expect($project->key)->toBe('REP')
        ->and($project->space_id)->toBe($this->space->id)
        ->and($project->next_task_number)->toBe(1);
});

test('a project key must be short, start with a letter and be unique for the user', function (string $key) {
    Project::factory()->for($this->user)->for($this->space)->create(['key' => 'TAKEN']);

    $this->actingAs($this->user)
        ->post(route('projects.store', $this->space), ['name' => 'Site', 'key' => $key])
        ->assertSessionHasErrors('key');
})->with([
    'missing' => [''],
    'too short' => ['A'],
    'too long' => ['TOOLONG'],
    'starts with a digit' => ['1AB'],
    'has a symbol' => ['A-B'],
    'already used, any case' => ['taken'],
]);

test('two users can use the same project key', function () {
    Project::factory()->create(['key' => 'REP']);

    $this->actingAs($this->user)
        ->post(route('projects.store', $this->space), ['name' => 'Repression', 'key' => 'REP'])
        ->assertSessionHasNoErrors();
});

test('a user cannot create a project in the space of another user', function () {
    $this->actingAs($this->user)
        ->post(route('projects.store', Space::factory()->create()), ['name' => 'Site', 'key' => 'SITE'])
        ->assertNotFound();

    expect(Project::query()->count())->toBe(0);
});

test('the project page lists the tasks of that project only', function () {
    $project = Project::factory()->for($this->user)->for($this->space)->create(['key' => 'REP']);
    $task = Task::factory()->for($this->user)->for($this->space)->for($project)->create(['number' => 7]);
    Task::factory()->for($this->user)->for($this->space)->create();

    $this->actingAs($this->user)
        ->get(route('projects.show', $project))
        ->assertInertia(fn (Assert $page) => $page
            ->component('tasks/index')
            ->where('scope.type', 'project')
            ->where('scope.project_id', $project->id)
            ->has('tasks', 1)
            ->where('tasks.0.id', $task->id)
            ->where('tasks.0.identifier', 'REP-7'));
});

test('a user cannot view the project of another user', function () {
    $this->actingAs($this->user)
        ->get(route('projects.show', Project::factory()->create()))
        ->assertNotFound();
});
