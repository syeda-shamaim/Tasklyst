<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_without_profile_is_redirected_by_middleware(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')->assertRedirect(route('profile.edit'));
        $this->actingAs($user)->get('/projects')->assertRedirect(route('profile.edit'));
    }

    public function test_profile_page_is_reachable_without_profile(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/profile')->assertOk()->assertSee('My Profile');
    }

    public function test_user_can_complete_profile_and_reach_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/profile', [
            'phone' => '+1 555 1234',
            'job_title' => 'Developer',
            'bio' => 'Hello',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('user_profiles', ['user_id' => $user->id, 'job_title' => 'Developer']);
        $this->actingAs($user)->get('/dashboard')->assertOk();
    }

    public function test_updating_profile_does_not_create_a_second_one(): void
    {
        $user = User::factory()->has(UserProfile::factory(), 'profile')->create();

        $this->actingAs($user)->put('/profile', [
            'phone' => '999',
            'job_title' => 'Manager',
        ]);

        $this->assertSame(1, UserProfile::where('user_id', $user->id)->count());
        $this->assertSame('Manager', $user->fresh()->profile->job_title);
    }

    public function test_profile_fields_are_required(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/profile', ['phone' => '', 'job_title' => ''])
            ->assertSessionHasErrors(['phone', 'job_title']);
    }
}
