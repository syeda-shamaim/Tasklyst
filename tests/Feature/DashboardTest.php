<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_only_own_statistics(): void
    {
        $user = User::factory()->has(UserProfile::factory(), 'profile')->create();

        $project = Project::factory()->for($user)->create(['status' => 'pending']);
        Project::factory()->for($user)->create(['status' => 'completed']);
        Task::factory()->for($project)->count(2)->create(['status' => 'in_progress']);
        Task::factory()->for($project)->create(['status' => 'completed', 'title' => 'My Finished Task']);

        // Data from another user must not be counted
        Task::factory()->count(5)->create(['status' => 'in_progress', 'title' => 'Other Users Task']);

        $response = $this->actingAs($user)->get('/dashboard')->assertOk();

        $response->assertViewHas('totalProjects', 2);
        $response->assertViewHas('pendingProjects', 1);
        $response->assertViewHas('completedProjects', 1);
        $response->assertViewHas('pendingTasks', 0);
        $response->assertViewHas('inProgressTasks', 2);
        $response->assertViewHas('completedTasks', 1);
        $response->assertSee('My Finished Task');
        $response->assertDontSee('Other Users Task');
    }

    public function test_new_user_sees_getting_started_checklist(): void
    {
        $user = User::factory()->has(UserProfile::factory(), 'profile')->create();

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('Getting started')
            ->assertSee('Create project');
    }

    public function test_getting_started_checklist_hides_once_user_has_tasks(): void
    {
        $user = User::factory()->has(UserProfile::factory(), 'profile')->create();
        Task::factory()->for(Project::factory()->for($user))->create();

        $this->actingAs($user)->get('/dashboard')->assertOk()->assertDontSee('Getting started');
    }
}
