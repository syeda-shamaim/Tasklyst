<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Basic CRUD for categories.
 *
 * Categories are shared labels (like "Bug" or "Design") that every user
 * can use on their tasks, so they have no owner and no policy.
 * When showing tasks inside a category we still only show the
 * logged-in user's own tasks.
 */
class CategoryController extends Controller
{
    /**
     * List all categories with the number of the user's tasks in each.
     */
    public function index(Request $request): View
    {
        $userId = $request->user()->id;

        $categories = Category::withCount([
            // Only count tasks whose project belongs to the logged-in user
            'tasks' => fn ($query) => $query->whereRelation('project', 'user_id', $userId),
        ])->orderBy('name')->paginate(15);

        return view('categories.index', ['categories' => $categories]);
    }

    /**
     * Show the "create category" form.
     */
    public function create(): View
    {
        return view('categories.create', ['category' => new Category]);
    }

    /**
     * Save a new category.
     */
    public function store(CategoryRequest $request): RedirectResponse
    {
        Category::create($request->validated());

        return redirect()->route('categories.index')->with('success', 'Category created.');
    }

    /**
     * Show one category and the user's tasks that use it.
     */
    public function show(Request $request, Category $category): View
    {
        $tasks = $category->tasks()
            ->whereRelation('project', 'user_id', $request->user()->id)
            ->with('project')
            ->get();

        return view('categories.show', ['category' => $category, 'tasks' => $tasks]);
    }

    /**
     * Show the "edit category" form.
     */
    public function edit(Category $category): View
    {
        return view('categories.edit', ['category' => $category]);
    }

    /**
     * Save changes to a category.
     */
    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()->route('categories.index')->with('success', 'Category updated.');
    }

    /**
     * Delete a category. It is removed from all tasks automatically
     * (cascadeOnDelete on the category_task pivot table).
     */
    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Category deleted.');
    }
}
