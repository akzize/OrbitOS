<?php

namespace Database\Factories;

use App\Enums\StatusCategory;
use App\Models\Space;
use App\Models\Status;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Status>
 */
class StatusFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'space_id' => Space::factory(),
            'name' => 'To do',
            'category' => StatusCategory::Todo,
        ];
    }

    /**
     * Indicate the category the status belongs to.
     */
    public function category(StatusCategory $category): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => Str::headline($category->value),
            'category' => $category,
        ]);
    }
}
