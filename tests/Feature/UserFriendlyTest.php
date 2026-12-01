<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests for the helper features: overdue tasks, progress bars,
 * empty states and the custom error pages.
 */
class UserFriendlyTest extends TestCase
{
    use RefreshDatabase;

    private function userWithProfile(): User
    {
        return User::factory()->has(UserProfile::factory(), 'profile')->create();
    }

    public function test_is_overdue(): void
    {
        $this->assertTrue(Task::factory()->make(['due_date' => today()->subDay(), 'status' => 'pending'])->isOverdue());
        $this->assertFalse(Task::factory()->make(['due_date' => today(), 'status' => 'pending'])->isOverdue());
        $this->assertFalse(Task::factory()->make(['due_date' => today()->addDay(), 'status' => 'pending'])->isOverdue());
        $this->assertFalse(Task::factory()->make(['due_date' => today()->subDay(), 'status' => 'completed'])->isOverdue());
        $this->assertFalse(Task::factory()->make(['due_date' => null, 'status' => 'pending'])->isOverdue());
    }

    public function test_overdue_badge_is_shown_in_task_list(): void
    {
        $user = $this->userWithProfile();
        $project = Project::factory()->for($user)->create();
        Task::factory()->for($project)->create(['due_date' => today()->subDays(3), 'status' => 'in_progress']);

        $this->actingAs($user)->get('/tasks')->assertSee('Overdue');
    }

    public function test_project_list_shows_task_progress(): void
    {
        $user = $this->userWithProfile();
        $project = Project::factory()->for($user)->create();
        Task::factory()->for($project)->count(3)->create(['status' => 'completed']);
        Task::factory()->for($project)->create(['status' => 'pending']);

        $this->actingAs($user)->get('/projects')->assertSee('3/4');
    }

    public function test_empty_lists_show_a_helpful_message(): void
    {
        $user = $this->userWithProfile();

        $this->actingAs($user)->get('/projects')->assertSee('Create your first project');
        $this->actingAs($user)->get('/tasks')->assertSee('Add your first task');
    }

    public function test_friendly_403_and_404_pages(): void
    {
        $user = $this->userWithProfile();
        $otherProject = Project::factory()->create();

        $this->actingAs($user)->get("/projects/{$otherProject->id}")
            ->assertForbidden()
            ->assertSee('Access denied')
            ->assertSee('Go to Dashboard');

        $this->actingAs($user)->get('/projects/999999')
            ->assertNotFound()
            ->assertSee('Page not found');
    }
}
