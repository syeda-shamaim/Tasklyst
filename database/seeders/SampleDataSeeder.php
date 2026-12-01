<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * OPTIONAL demo data. It is NOT run by "php artisan db:seed", so the real
 * database stays clean. Run it only when you want sample data to look at:
 *
 *     php artisan db:seed --class=SampleDataSeeder
 *
 * Creates sample users. Each user gets a profile, some projects,
 * and each project gets some tasks with random categories.
 * Every sample user's password is: password
 */
class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Demo User', 'email' => 'demo@example.com'],
            ['name' => 'Jane Smith', 'email' => 'jane@example.com'],
        ];

        $categories = Category::all();

        foreach ($users as $data) {
            // The factory sets the password to "password" (hashed).
            $user = User::factory()->create($data);

            // hasOne: create this user's profile
            $user->profile()->create([
                'phone' => '+1 555 0100',
                'job_title' => 'Software Developer',
                'bio' => 'Sample profile created by the database seeder.',
            ]);

            // hasMany: 3 projects for this user
            $projects = Project::factory()
                ->count(3)
                ->for($user)
                ->sequence(['status' => 'pending'], ['status' => 'completed'])
                ->create();

            foreach ($projects as $project) {
                // hasMany: 4 tasks per project
                $tasks = Task::factory()->count(4)->for($project)->create();

                // belongsToMany: give each task 1 or 2 random categories
                foreach ($tasks as $task) {
                    $task->categories()->attach(
                        $categories->random(rand(1, 2))->pluck('id')
                    );
                }
            }
        }

        // A user WITHOUT a profile, to demonstrate the profile middleware.
        User::factory()->create([
            'name' => 'New User',
            'email' => 'new@example.com',
        ]);
    }
}
