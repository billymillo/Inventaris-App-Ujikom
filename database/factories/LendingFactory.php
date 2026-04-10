<?php

namespace Database\Factories;

use App\Models\Lending;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lending>
 */
class LendingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array {
        return [
            'item_id' => \App\Models\Item::factory(),
            'total' => fake()->numberBetween(1, 3),
            'borrower' => fake()->name(),
            'description' => fake()->word(),
            'status' => fake()->randomElement(['borrowed', 'returned']),
            'edited_by' => 'Admin',
            'presence' => 1,
        ];
    }
}
