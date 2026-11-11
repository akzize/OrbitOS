<?php

use App\Actions\Spaces\CreateSpace;
use App\Enums\StatusCategory;
use App\Models\Space;
use App\Models\User;

test('a new space is seeded with the default statuses and task types', function () {
    $user = User::factory()->create();

    $space = app(CreateSpace::class)->handle($user, ['name' => 'Day Job']);

    expect($space->user_id)->toBe($user->id)
        ->and($space->slug)->toBe('day-job')
        ->and($space->statuses->pluck('category')->all())->toBe(StatusCategory::cases())
        ->and($space->statuses->where('is_default', true)->sole()->category)->toBe(StatusCategory::Todo)
        ->and($space->taskTypes->pluck('name')->all())
        ->toBe(['Bug', 'Feature', 'Refactor', 'Chore', 'Research', 'Meeting']);
});

test('a space gets a distinct slug when the user already has one with the same name', function () {
    $user = User::factory()->create();
    Space::factory()->for($user)->create(['slug' => 'freelance']);
    Space::factory()->for($user)->trashed()->create(['slug' => 'freelance-2']);

    $space = app(CreateSpace::class)->handle($user, ['name' => 'Freelance']);

    expect($space->slug)->toBe('freelance-3');
});

test('two users can have spaces with the same slug', function () {
    Space::factory()->create(['slug' => 'freelance']);

    $space = app(CreateSpace::class)->handle(User::factory()->create(), ['name' => 'Freelance']);

    expect($space->slug)->toBe('freelance');
});

test('new spaces are positioned after the existing ones', function () {
    $user = User::factory()->create();
    Space::factory()->for($user)->create(['position' => 4]);

    $space = app(CreateSpace::class)->handle($user, ['name' => 'Learning']);

    expect($space->position)->toBe(5);
});
