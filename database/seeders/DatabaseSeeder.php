<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Run with: php artisan db:seed (or php artisan migrate --seed)
     *
     * Only the starting categories are created here; no fake users,
     * projects or tasks. Real data comes from people using the app.
     *
     * Optional sample data for demos: php artisan db:seed --class=SampleDataSeeder
     */
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
        ]);
    }
}
