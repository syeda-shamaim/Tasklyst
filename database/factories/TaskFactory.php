<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'title' => fake()->randomElement([
                'Write requirements', 'Create wireframes', 'Set up database', 'Build login page',
                'Fix layout bug', 'Write unit tests', 'Review pull request', 'Update documentation',
                'Deploy to staging', 'Meet with client', 'Prepare demo', 'Optimize images',
            ]),
            'description' => fake()->sentence(12),
            'status' => fake()->randomElement(Task::STATUSES),
            'due_date' => fake()->optional()->dateTimeBetween('now', '+2 months'),
        ];
    }
}
