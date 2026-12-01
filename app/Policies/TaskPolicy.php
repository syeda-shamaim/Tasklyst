<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

/**
 * Authorization rules for tasks.
 *
 * Tasks do not store a user_id. A task belongs to a project and the
 * project belongs to a user, so the owner of a task is the owner of
 * its project: $task->project->user_id.
 */
class TaskPolicy
{
    public function view(User $user, Task $task): bool
    {
        return $user->id === $task->project->user_id;
    }

    public function update(User $user, Task $task): bool
    {
        return $user->id === $task->project->user_id;
    }

    public function delete(User $user, Task $task): bool
    {
        return $user->id === $task->project->user_id;
    }
}
