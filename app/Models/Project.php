<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// user_id is NOT fillable: it is always set through $user->projects()->create(...)
#[Fillable(['name', 'description', 'status'])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    /** The allowed values for the "status" column. */
    public const STATUSES = ['pending', 'completed'];

    /**
     * Inverse of one-to-many: a project belongs to a user (its owner).
     * Usage: $project->user
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * One-to-many: a project has many tasks.
     * Usage: $project->tasks
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    /**
     * Local scope: only completed projects.
     * Usage: Project::completed()->get() or $user->projects()->completed()->count()
     */
    public function scopeCompleted(Builder $query): void
    {
        // "projects.status" (not just "status") avoids ambiguity when the query joins other tables.
        $query->where('projects.status', 'completed');
    }

    /**
     * Local scope: only pending projects.
     * Usage: Project::pending()->get()
     */
    public function scopePending(Builder $query): void
    {
        $query->where('projects.status', 'pending');
    }
}
