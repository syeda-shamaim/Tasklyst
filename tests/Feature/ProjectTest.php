<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    /** Helper: a user who has completed their profile. */
    private function userWithProfile(): User
    {
        return User::factory()->has(UserProfile::factory(), 'profile')->create();
    }

    public function test_index_only_lists_own_projects(): void
    {
        $user = $this->userWithProfile();
        Project::factory()->for($user)->create(['name' => 'My Project']);
        Project::factory()->create(['name' => 'Someone Elses Project']);

        $this->actingAs($user)->get('/projects')
            ->assertOk()
            ->assertSee('My Project')
            ->assertDontSee('Someone Elses Project');
    }

    public function test_index_can_filter_by_status(): void
    {
        $user = $this->userWithProfile();
        Project::factory()->for($user)->create(['name' => 'Done Project', 'status' => 'completed']);
        Project::factory()->for($user)->create(['name' => 'Open Project', 'status' => 'pending']);

        $this->actingAs($user)->get('/projects?status=completed')
            ->assertSee('Done Project')
            ->assertDontSee('Open Project');

        $this->actingAs($user)->get('/projects?status=pending')
            ->assertSee('Open Project')
            ->assertDontSee('Done Project');
    }

    public function test_user_can_create_project(): void
    {
        $user = $this->userWithProfile();

        $this->actingAs($user)->get('/projects/create')->assertOk();

        $this->actingAs($user)->post('/projects', [
            'name' => 'Website Redesign',
            'description' => 'New look',
            'status' => 'pending',
        ])->assertRedirect();

        $this->assertDatabaseHas('projects', ['name' => 'Website Redesign', 'user_id' => $user->id]);
    }

    public function test_project_is_validated(): void
    {
        $user = $this->userWithProfile();

        $this->actingAs($user)->post('/projects', ['name' => '', 'status' => 'archived'])
            ->assertSessionHasErrors(['name', 'status']);
    }

    public function test_owner_can_view_edit_and_update_project(): void
    {
        $user = $this->userWithProfile();
        $project = Project::factory()->for($user)->create();

        $this->actingAs($user)->get("/projects/{$project->id}")->assertOk()->assertSee($project->name);
        $this->actingAs($user)->get("/projects/{$project->id}/edit")->assertOk();

        $this->actingAs($user)->put("/projects/{$project->id}", [
            'name' => 'Renamed',
            'status' => 'completed',
        ])->assertRedirect(route('projects.show', $project));

        $this->assertSame('Renamed', $project->fresh()->name);
        $this->assertSame('completed', $project->fresh()->status);
    }

    public function test_deleting_project_deletes_its_tasks(): void
    {
        $user = $this->userWithProfile();
        $project = Project::factory()->for($user)->create();
        $task = Task::factory()->for($project)->create();

        $this->actingAs($user)->delete("/projects/{$project->id}")->assertRedirect(route('projects.index'));

        $this->assertModelMissing($project);
        $this->assertModelMissing($task);
    }

    public function test_user_cannot_access_another_users_project(): void
    {
        $user = $this->userWithProfile();
        $project = Project::factory()->create(); // owned by a different user

        $this->actingAs($user)->get("/projects/{$project->id}")->assertForbidden();
        $this->actingAs($user)->get("/projects/{$project->id}/edit")->assertForbidden();
        $this->actingAs($user)->put("/projects/{$project->id}", ['name' => 'Hacked', 'status' => 'pending'])->assertForbidden();
        $this->actingAs($user)->delete("/projects/{$project->id}")->assertForbidden();

        $this->assertModelExists($project);
        $this->assertNotSame('Hacked', $project->fresh()->name);
    }

    public function test_project_scopes(): void
    {
        Project::factory()->count(2)->create(['status' => 'completed']);
        Project::factory()->count(3)->create(['status' => 'pending']);

        $this->assertSame(2, Project::completed()->count());
        $this->assertSame(3, Project::pending()->count());
    }
}
