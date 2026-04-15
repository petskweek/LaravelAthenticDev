<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Kevin',
            'email' => 'kevin@example.com',
        ]);

        $gadgets = Category::create(['name' => 'Gadgets']);
        $supplies = Category::create(['name' => 'Supplies']);

        Product::create([
            'name' => 'Smartphone',
            'price' => 10000,
            'category_id' => $gadgets->id
        ]);

        Product::create([
            'name' => 'Ballpen',
            'price' => 500,
            'category_id' => $supplies->id
        ]);
    }
}
