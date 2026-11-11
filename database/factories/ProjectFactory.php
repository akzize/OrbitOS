<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Space;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'space_id' => fn (array $attributes) => Space::factory()->state(['user_id' => $attributes['user_id']]),
            'name' => fake()->words(2, true),
            'key' => fake()->unique()->lexify('???'),
        ];
    }

    /**
     * Configure the model factory.
     */
    public function configure(): static
    {
        return $this->afterMaking(function (Project $project): void {
            $project->key = strtoupper($project->key);
        });
    }
}
