<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

/**
 * Creates a fixed list of categories that every user can put on tasks.
 */
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $names = ['Bug', 'Feature', 'Design', 'Testing', 'Documentation', 'Urgent'];

        foreach ($names as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
