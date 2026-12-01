@extends('layouts.app')

@section('title', $project->name)

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Projects</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $project->name }}</li>
        </ol>
    </nav>

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1">{{ $project->name }}</h1>
            <x-status-badge :status="$project->status" />
        </div>
        <div class="text-nowrap">
            <a href="{{ route('projects.edit', $project) }}" class="btn btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
            <form method="POST" action="{{ route('projects.destroy', $project) }}" class="d-inline"
                  onsubmit="return confirm('Delete this project and all of its tasks? This cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger"><i class="bi bi-trash"></i> Delete</button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h2 class="h6 text-muted">Description</h2>
            <p>{{ $project->description ?: 'No description.' }}</p>

            <h2 class="h6 text-muted">Progress</h2>
            <div style="max-width: 400px;">
                <x-progress :done="$project->tasks->where('status', 'completed')->count()" :total="$project->tasks->count()" />
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-2">
        <h2 class="h5 mb-0">Tasks ({{ $project->tasks->count() }})</h2>
        {{-- Pre-select this project on the task form --}}
        <a href="{{ route('tasks.create', ['project_id' => $project->id]) }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg"></i> Add Task
        </a>
    </div>

    <div class="card shadow-sm">
        @if ($project->tasks->isEmpty())
            <div class="card-body text-center py-5">
                <i class="bi bi-list-check display-6 text-muted"></i>
                <p class="text-muted mt-2">This project has no tasks yet.</p>
                <a href="{{ route('tasks.create', ['project_id' => $project->id]) }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Add the first task
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Categories</th>
                            <th>Due Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($project->tasks as $task)
                            <tr>
                                <td><a href="{{ route('tasks.show', $task) }}">{{ $task->title }}</a></td>
                                <td><x-status-badge :status="$task->status" /></td>
                                <td>
                                    @foreach ($task->categories as $category)
                                        <span class="badge text-bg-info">{{ $category->name }}</span>
                                    @endforeach
                                </td>
                                <td><x-due-date :task="$task" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
