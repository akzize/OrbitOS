<?php

namespace Database\Factories;

use App\Enums\StatusCategory;
use App\Models\Space;
use App\Models\Status;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state: a task in a space, without a project.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'space_id' => fn (array $attributes) => Space::factory()->state(['user_id' => $attributes['user_id']]),
            'status_id' => fn (array $attributes) => Status::factory()->state(['space_id' => $attributes['space_id']]),
            'title' => fake()->sentence(4),
        ];
    }

    /**
     * Indicate that the task sits in the Inbox: no space, project or status.
     */
    public function inbox(): static
    {
        return $this->state(fn (array $attributes) => [
            'space_id' => null,
            'project_id' => null,
            'status_id' => null,
        ]);
    }

    /**
     * Indicate that the task has a status of the given category, in the task's own space.
     */
    public function withStatus(StatusCategory $category): static
    {
        return $this->state([
            'status_id' => fn (array $attributes) => Status::factory()
                ->category($category)
                ->state(['space_id' => $attributes['space_id']]),
        ]);
    }
}
