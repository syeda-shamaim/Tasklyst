<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    private function userWithProfile(): User
    {
        return User::factory()->has(UserProfile::factory(), 'profile')->create();
    }

    public function test_user_can_list_and_create_categories(): void
    {
        $user = $this->userWithProfile();
        Category::factory()->create(['name' => 'Bug']);

        $this->actingAs($user)->get('/categories')->assertOk()->assertSee('Bug');
        $this->actingAs($user)->get('/categories/create')->assertOk();

        $this->actingAs($user)->post('/categories', ['name' => 'Design'])
            ->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', ['name' => 'Design']);
    }

    public function test_category_name_is_required_and_unique(): void
    {
        $user = $this->userWithProfile();
        Category::factory()->create(['name' => 'Bug']);

        $this->actingAs($user)->post('/categories', ['name' => ''])->assertSessionHasErrors('name');
        $this->actingAs($user)->post('/categories', ['name' => 'Bug'])->assertSessionHasErrors('name');
    }

    public function test_user_can_update_category_keeping_same_name(): void
    {
        $user = $this->userWithProfile();
        $category = Category::factory()->create(['name' => 'Bug']);

        $this->actingAs($user)->get("/categories/{$category->id}/edit")->assertOk();

        // Saving with its own name must not trigger the "unique" error
        $this->actingAs($user)->put("/categories/{$category->id}", ['name' => 'Bug'])
            ->assertSessionHasNoErrors();

        $this->actingAs($user)->put("/categories/{$category->id}", ['name' => 'Bugs']);
        $this->assertSame('Bugs', $category->fresh()->name);
    }

    public function test_deleting_category_removes_it_from_tasks(): void
    {
        $user = $this->userWithProfile();
        $category = Category::factory()->create();
        $task = Task::factory()->create();
        $task->categories()->attach($category);

        $this->actingAs($user)->delete("/categories/{$category->id}")->assertRedirect(route('categories.index'));

        $this->assertModelMissing($category);
        $this->assertModelExists($task);
        $this->assertDatabaseMissing('category_task', ['category_id' => $category->id]);
    }

    public function test_show_lists_only_own_tasks_in_category(): void
    {
        $user = $this->userWithProfile();
        $category = Category::factory()->create();

        $myTask = Task::factory()->for(Project::factory()->for($user))->create(['title' => 'Mine']);
        $otherTask = Task::factory()->create(['title' => 'Not mine']);
        $category->tasks()->attach([$myTask->id, $otherTask->id]);

        $this->actingAs($user)->get("/categories/{$category->id}")
            ->assertOk()
            ->assertSee('Mine')
            ->assertDontSee('Not mine');
    }
}
