<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    private function userWithProfile(): User
    {
        return User::factory()->has(UserProfile::factory(), 'profile')->create();
    }

    public function test_index_only_lists_own_tasks(): void
    {
        $user = $this->userWithProfile();
        $project = Project::factory()->for($user)->create();
        Task::factory()->for($project)->create(['title' => 'My Task']);
        Task::factory()->create(['title' => 'Someone Elses Task']);

        $this->actingAs($user)->get('/tasks')
            ->assertOk()
            ->assertSee('My Task')
            ->assertDontSee('Someone Elses Task');
    }

    public function test_index_can_filter_by_status(): void
    {
        $user = $this->userWithProfile();
        $project = Project::factory()->for($user)->create();
        Task::factory()->for($project)->create(['title' => 'Busy Task', 'status' => 'in_progress']);
        Task::factory()->for($project)->create(['title' => 'Done Task', 'status' => 'completed']);

        $this->actingAs($user)->get('/tasks?status=in_progress')
            ->assertSee('Busy Task')
            ->assertDontSee('Done Task');
    }

    public function test_user_can_create_task_with_categories(): void
    {
        $user = $this->userWithProfile();
        $project = Project::factory()->for($user)->create();
        $categories = Category::factory()->count(2)->create();

        $this->actingAs($user)->get("/tasks/create?project_id={$project->id}")->assertOk();

        $this->actingAs($user)->post('/tasks', [
            'project_id' => $project->id,
            'title' => 'Write tests',
            'status' => 'in_progress',
            'due_date' => '2027-01-15',
            'categories' => $categories->pluck('id')->all(),
        ])->assertRedirect();

        $task = Task::where('title', 'Write tests')->first();
        $this->assertNotNull($task);
        $this->assertSame($project->id, $task->project_id);
        $this->assertCount(2, $task->categories);
    }

    public function test_task_is_validated(): void
    {
        $user = $this->userWithProfile();

        $this->actingAs($user)->post('/tasks', [
            'project_id' => '',
            'title' => '',
            'status' => 'done',
            'due_date' => 'not-a-date',
            'categories' => [999],
        ])->assertSessionHasErrors(['project_id', 'title', 'status', 'due_date', 'categories.0']);
    }

    public function test_user_cannot_add_task_to_another_users_project(): void
    {
        $user = $this->userWithProfile();
        $otherProject = Project::factory()->create();

        $this->actingAs($user)->post('/tasks', [
            'project_id' => $otherProject->id,
            'title' => 'Sneaky task',
            'status' => 'pending',
        ])->assertSessionHasErrors('project_id');

        $this->assertDatabaseMissing('tasks', ['title' => 'Sneaky task']);
    }

    public function test_owner_can_update_task_and_sync_categories(): void
    {
        $user = $this->userWithProfile();
        $project = Project::factory()->for($user)->create();
        $task = Task::factory()->for($project)->create();
        [$a, $b] = Category::factory()->count(2)->create();
        $task->categories()->attach($a);

        $this->actingAs($user)->get("/tasks/{$task->id}")->assertOk();
        $this->actingAs($user)->get("/tasks/{$task->id}/edit")->assertOk();

        $this->actingAs($user)->put("/tasks/{$task->id}", [
            'project_id' => $project->id,
            'title' => 'Updated title',
            'status' => 'completed',
            'categories' => [$b->id],
        ])->assertRedirect(route('tasks.show', $task));

        $task->refresh();
        $this->assertSame('Updated title', $task->title);
        $this->assertSame('completed', $task->status);
        $this->assertSame([$b->id], $task->categories->pluck('id')->all());
    }

    public function test_owner_can_delete_task(): void
    {
        $user = $this->userWithProfile();
        $task = Task::factory()->for(Project::factory()->for($user))->create();

        $this->actingAs($user)->delete("/tasks/{$task->id}")->assertRedirect(route('tasks.index'));

        $this->assertModelMissing($task);
    }

    public function test_user_cannot_access_another_users_task(): void
    {
        $user = $this->userWithProfile();
        $task = Task::factory()->create(); // belongs to someone else's project
        $category = Category::factory()->create();

        $this->actingAs($user)->get("/tasks/{$task->id}")->assertForbidden();
        $this->actingAs($user)->get("/tasks/{$task->id}/edit")->assertForbidden();
        $this->actingAs($user)->delete("/tasks/{$task->id}")->assertForbidden();
        $this->actingAs($user)->post("/tasks/{$task->id}/categories", ['category_id' => $category->id])->assertForbidden();

        $this->assertModelExists($task);
    }

    public function test_owner_can_assign_and_remove_a_category(): void
    {
        $user = $this->userWithProfile();
        $task = Task::factory()->for(Project::factory()->for($user))->create();
        $category = Category::factory()->create();

        $this->actingAs($user)->post("/tasks/{$task->id}/categories", ['category_id' => $category->id])->assertRedirect();
        $this->assertTrue($task->categories()->where('categories.id', $category->id)->exists());

        // Assigning the same category twice must not fail or duplicate it
        $this->actingAs($user)->post("/tasks/{$task->id}/categories", ['category_id' => $category->id]);
        $this->assertSame(1, $task->categories()->count());

        $this->actingAs($user)->delete("/tasks/{$task->id}/categories/{$category->id}")->assertRedirect();
        $this->assertSame(0, $task->categories()->count());
    }

    public function test_by_status_scope(): void
    {
        Task::factory()->count(2)->create(['status' => 'pending']);
        Task::factory()->count(1)->create(['status' => 'in_progress']);

        $this->assertSame(2, Task::byStatus('pending')->count());
        $this->assertSame(1, Task::byStatus('in_progress')->count());
        $this->assertSame(0, Task::byStatus('completed')->count());
    }
}
