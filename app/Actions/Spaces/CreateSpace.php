<?php

namespace App\Actions\Spaces;

use App\Enums\StatusCategory;
use App\Models\Space;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateSpace
{
    /**
     * The statuses every new space starts with, in board order.
     *
     * @var list<array{name: string, category: StatusCategory, is_default?: bool}>
     */
    private const array DEFAULT_STATUSES = [
        ['name' => 'Backlog', 'category' => StatusCategory::Backlog],
        ['name' => 'To do', 'category' => StatusCategory::Todo, 'is_default' => true],
        ['name' => 'In progress', 'category' => StatusCategory::InProgress],
        ['name' => 'Waiting', 'category' => StatusCategory::Waiting],
        ['name' => 'Review', 'category' => StatusCategory::Review],
        ['name' => 'Done', 'category' => StatusCategory::Done],
        ['name' => 'Cancelled', 'category' => StatusCategory::Cancelled],
    ];

    /**
     * The task types every new space starts with.
     *
     * @var list<array{name: string, icon: string}>
     */
    private const array DEFAULT_TASK_TYPES = [
        ['name' => 'Bug', 'icon' => '🐞'],
        ['name' => 'Feature', 'icon' => '✨'],
        ['name' => 'Refactor', 'icon' => '🔧'],
        ['name' => 'Chore', 'icon' => '🧹'],
        ['name' => 'Research', 'icon' => '🔎'],
        ['name' => 'Meeting', 'icon' => '🗣️'],
    ];

    /**
     * Create a space for the user, seeded with the default statuses and task types.
     *
     * @param  array{name: string, icon?: string|null, color?: string, description?: string|null, default_hourly_rate?: float|string|null, currency?: string, billable_by_default?: bool, weekly_hours_target?: int|null}  $attributes
     */
    public function handle(User $user, array $attributes): Space
    {
        return DB::transaction(function () use ($user, $attributes): Space {
            $space = $user->spaces()->create([
                ...$attributes,
                'slug' => $this->uniqueSlug($user, $attributes['name']),
                'position' => (int) $user->spaces()->max('position') + 1,
            ]);

            $space->statuses()->createMany(
                collect(self::DEFAULT_STATUSES)->map(fn (array $status, int $index): array => [...$status, 'position' => $index]),
            );

            $space->taskTypes()->createMany(
                collect(self::DEFAULT_TASK_TYPES)->map(fn (array $type, int $index): array => [...$type, 'position' => $index]),
            );

            return $space;
        });
    }

    /**
     * Build a slug from the name that no other space of the user has, archived and deleted ones included.
     */
    private function uniqueSlug(User $user, string $name): string
    {
        $base = Str::slug($name) ?: 'space';
        $taken = $user->spaces()->withTrashed()->where('slug', 'like', "{$base}%")->pluck('slug');

        $slug = $base;

        for ($suffix = 2; $taken->contains($slug); $suffix++) {
            $slug = "{$base}-{$suffix}";
        }

        return $slug;
    }
}
