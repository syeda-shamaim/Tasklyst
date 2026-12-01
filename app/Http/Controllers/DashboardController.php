<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Shows the dashboard with a few simple statistics.
 * A single-action ("invokable") controller: it only has __invoke().
 */
class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return view('dashboard', [
            // Project counts using the completed() and pending() scopes
            'totalProjects' => $user->projects()->count(),
            'completedProjects' => $user->projects()->completed()->count(),
            'pendingProjects' => $user->projects()->pending()->count(),

            // Task counts using the byStatus() scope
            'pendingTasks' => $user->tasks()->byStatus('pending')->count(),
            'inProgressTasks' => $user->tasks()->byStatus('in_progress')->count(),
            'completedTasks' => $user->tasks()->byStatus('completed')->count(),

            // The 5 newest tasks
            'recentTasks' => $user->tasks()->with('project')->latest('tasks.created_at')->take(5)->get(),
        ]);
    }
}
