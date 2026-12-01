<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/**
 * Assigns a single category to a task, or removes one,
 * from the task details page. Works on the category_task pivot table.
 */
class TaskCategoryController extends Controller
{
    /**
     * Assign (attach) a category to a task.
     */
    public function store(Request $request, Task $task): RedirectResponse
    {
        Gate::authorize('update', $task);

        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
        ]);

        // Like attach(), but does nothing if the category is already on the task
        $task->categories()->syncWithoutDetaching([$validated['category_id']]);

        return back()->with('success', 'Category assigned.');
    }

    /**
     * Remove (detach) a category from a task.
     */
    public function destroy(Task $task, Category $category): RedirectResponse
    {
        Gate::authorize('update', $task);

        $task->categories()->detach($category->id);

        return back()->with('success', 'Category removed.');
    }
}
