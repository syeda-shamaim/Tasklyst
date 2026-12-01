<?php

namespace App\Models;

use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['project_id', 'title', 'description', 'status', 'due_date'])]
class Task extends Model
{
    /** @use HasFactory<TaskFactory> */
    use HasFactory;

    /** The allowed values for the "status" column. */
    public const STATUSES = ['pending', 'in_progress', 'completed'];

    /**
     * Cast due_date to a Carbon date object so we can call ->format() on it.
     */
    protected function casts(): array
    {
        return [
            'due_date' => 'date',
        ];
    }

    /**
     * Inverse of one-to-many: a task belongs to a project.
     * Usage: $task->project
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Many-to-many: a task can have many categories (through the category_task pivot table).
     * Usage: $task->categories, $task->categories()->attach($id), ->detach($id), ->sync([...])
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class)->withTimestamps();
    }

    /**
     * A task is overdue when its due date is before today and it is not completed yet.
     * Usage in Blade: @if ($task->isOverdue()) ... @endif
     */
    public function isOverdue(): bool
    {
        return $this->due_date !== null
            && $this->due_date->lt(today())
            && $this->status !== 'completed';
    }

    /**
     * Local scope with a parameter: filter tasks by status.
     * Usage: Task::byStatus('in_progress')->get()
     */
    public function scopeByStatus(Builder $query, string $status): void
    {
        // "tasks.status" (not just "status") avoids ambiguity, e.g. in $user->tasks()
        // where the tasks table is joined with projects, which also has a status column.
        $query->where('tasks.status', $status);
    }
}
