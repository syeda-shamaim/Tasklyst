<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Category;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * CRUD for tasks. Every task belongs to one of the user's projects.
 */
class TaskController extends Controller
{
    /**
     * List all tasks from all of the user's projects,
     * optionally filtered by status (?status=pending|in_progress|completed).
     */
    public function index(Request $request): View
    {
        // $user->tasks() is a hasManyThrough relationship (users -> projects -> tasks)
        $query = $request->user()->tasks()
            ->with(['project', 'categories'])
            ->latest('tasks.created_at');

        $status = $request->query('status');

        // Use the byStatus() scope from the Task model, only for valid statuses
        if (in_array($status, Task::STATUSES)) {
            $query->byStatus($status);
        }

        return view('tasks.index', [
            'tasks' => $query->paginate(10)->withQueryString(),
            'status' => $status,
        ]);
    }

    /**
     * Show the "create task" form. If ?project_id=... is given
     * (from the project page), that project is pre-selected.
     */
    public function create(Request $request): View
    {
        return view('tasks.create', [
            'task' => new Task([
                'project_id' => $request->query('project_id'),
                'status' => 'pending',
            ]),
            'projects' => $request->user()->projects()->orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Save a new task and attach the selected categories.
     */
    public function store(TaskRequest $request): RedirectResponse
    {
        // TaskRequest already checked that project_id is one of the user's projects.
        $task = Task::create($request->safe()->except('categories'));

        // sync() writes the selected category ids into the category_task pivot table
        $task->categories()->sync($request->validated('categories', []));

        return redirect()->route('tasks.show', $task)->with('success', 'Task created.');
    }

    /**
     * Show one task with its project and categories.
     */
    public function show(Task $task): View
    {
        Gate::authorize('view', $task);

        $task->load(['project', 'categories']);

        return view('tasks.show', [
            'task' => $task,
            // Categories not yet on this task, for the "Assign category" dropdown
            'availableCategories' => Category::whereNotIn('id', $task->categories->pluck('id'))
                ->orderBy('name')
                ->get(),
        ]);
    }

    /**
     * Show the "edit task" form.
     */
    public function edit(Request $request, Task $task): View
    {
        Gate::authorize('update', $task);

        return view('tasks.edit', [
            'task' => $task,
            'projects' => $request->user()->projects()->orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Save changes to a task and its categories.
     */
    public function update(TaskRequest $request, Task $task): RedirectResponse
    {
        Gate::authorize('update', $task);

        $task->update($request->safe()->except('categories'));

        // sync() adds newly checked categories and removes unchecked ones
        $task->categories()->sync($request->validated('categories', []));

        return redirect()->route('tasks.show', $task)->with('success', 'Task updated.');
    }

    /**
     * Delete a task. Its rows in category_task are removed automatically (cascade).
     */
    public function destroy(Task $task): RedirectResponse
    {
        Gate::authorize('delete', $task);

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted.');
    }
}
