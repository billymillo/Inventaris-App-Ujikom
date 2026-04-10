<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat 5 User (termasuk kolom is_password_updated)
        \App\Models\User::factory(5)->create();

        // 2. Buat 3 Kategori
        $categories = \App\Models\Category::factory(3)->create();

        // 3. Buat 10 Item (mengambil random category_id dari yang sudah dibuat)
        $items = \App\Models\Item::factory(10)->create([
            'category_id' => fn() => $categories->random()->id,
        ]);

        // 4. Buat 5 Lending (mengambil random item_id dari yang sudah dibuat)
        \App\Models\Lending::factory(5)->create([
            'item_id' => fn() => $items->random()->id,
        ]);
    }
}
