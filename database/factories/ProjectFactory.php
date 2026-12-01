<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->randomElement([
                'Company Website', 'Mobile App', 'Marketing Campaign', 'Customer Portal',
                'Internal Dashboard', 'Online Store', 'Blog Redesign', 'Office Move',
            ]).' '.fake()->numberBetween(1, 99),
            'description' => fake()->sentence(15),
            'status' => fake()->randomElement(Project::STATUSES),
        ];
    }
}
