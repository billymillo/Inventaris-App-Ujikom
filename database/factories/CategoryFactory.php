<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array {
        return [
            'name' => fake()->randomElement(['Elektronik', 'Furniture', 'Alat Tulis', 'Olahraga']),
            'division' => fake()->randomElement(['Sarpras', 'Kurikulum', 'Kesiswaan']),
            'total_items' => 0, // Nanti diupdate otomatis saat buat Item
            'presence' => 1,
        ];
    }
}
