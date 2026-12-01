<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

/**
 * Authorization rules for projects: a user may only see, edit
 * and delete projects they own.
 *
 * Laravel finds this policy automatically because of the naming
 * convention (App\Models\Project -> App\Policies\ProjectPolicy).
 * Controllers call it with Gate::authorize('update', $project).
 * If a method returns false, Laravel responds with 403 Forbidden.
 */
class ProjectPolicy
{
    public function view(User $user, Project $project): bool
    {
        return $user->id === $project->user_id;
    }

    public function update(User $user, Project $project): bool
    {
        return $user->id === $project->user_id;
    }

    public function delete(User $user, Project $project): bool
    {
        return $user->id === $project->user_id;
    }
}
