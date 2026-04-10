<?php

namespace Database\Factories;

use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Item>
 */
class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array {
        return [
            'name' => fake()->word(),
            'category_id' => \App\Models\Category::factory(), // Otomatis buat kategori jika belum ada
            'total' => fake()->numberBetween(10, 50),
            'repair' => fake()->numberBetween(0, 5),
            'lending' => fake()->numberBetween(0, 5),
            'total_lending' => 0,
            'presence' => 1,
        ];
    }
}
