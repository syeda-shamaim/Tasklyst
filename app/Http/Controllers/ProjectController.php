<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * CRUD for projects. Users only ever see their own projects:
 * - lists are loaded through $request->user()->projects()
 * - single projects are checked with the ProjectPolicy (Gate::authorize)
 */
class ProjectController extends Controller
{
    /**
     * List the user's projects, optionally filtered by status (?status=pending|completed).
     */
    public function index(Request $request): View
    {
        // withCount adds "tasks_count" and "completed_tasks_count" to every project
        // (used for the progress bar), without loading all the tasks.
        $query = $request->user()->projects()
            ->withCount([
                'tasks',
                'tasks as completed_tasks_count' => fn ($query) => $query->byStatus('completed'),
            ])
            ->latest();

        // Use the local scopes defined in the Project model
        if ($request->query('status') === 'completed') {
            $query->completed();
        } elseif ($request->query('status') === 'pending') {
            $query->pending();
        }

        return view('projects.index', [
            'projects' => $query->paginate(10)->withQueryString(),
            'status' => $request->query('status'),
        ]);
    }

    /**
     * Show the "create project" form.
     */
    public function create(): View
    {
        return view('projects.create', ['project' => new Project(['status' => 'pending'])]);
    }

    /**
     * Save a new project. Creating it through the relationship
     * fills in user_id automatically.
     */
    public function store(ProjectRequest $request): RedirectResponse
    {
        $project = $request->user()->projects()->create($request->validated());

        return redirect()->route('projects.show', $project)->with('success', 'Project created.');
    }

    /**
     * Show one project together with its tasks.
     */
    public function show(Project $project): View
    {
        Gate::authorize('view', $project);

        // Eager load tasks and their categories to avoid the "N+1 queries" problem
        $project->load('tasks.categories');

        return view('projects.show', ['project' => $project]);
    }

    /**
     * Show the "edit project" form.
     */
    public function edit(Project $project): View
    {
        Gate::authorize('update', $project);

        return view('projects.edit', ['project' => $project]);
    }

    /**
     * Save changes to a project.
     */
    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        Gate::authorize('update', $project);

        $project->update($request->validated());

        return redirect()->route('projects.show', $project)->with('success', 'Project updated.');
    }

    /**
     * Delete a project. Its tasks are deleted too (cascadeOnDelete in the migration).
     */
    public function destroy(Project $project): RedirectResponse
    {
        Gate::authorize('delete', $project);

        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project deleted.');
    }
}
