@extends('layouts.app')

@section('title', 'Tasks')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Tasks</h1>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New Task</a>
    </div>

    {{-- Status filter (uses the byStatus() scope in the controller) --}}
    <div class="btn-group mb-3 flex-wrap">
        <a href="{{ route('tasks.index') }}"
           class="btn btn-outline-secondary btn-sm {{ ! $status ? 'active' : '' }}">All</a>
        @foreach (\App\Models\Task::STATUSES as $option)
            <a href="{{ route('tasks.index', ['status' => $option]) }}"
               class="btn btn-outline-secondary btn-sm {{ $status === $option ? 'active' : '' }}">
                {{ ucfirst(str_replace('_', ' ', $option)) }}
            </a>
        @endforeach
    </div>

    @if ($tasks->isEmpty())
        {{-- Friendly empty state --}}
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-list-check display-5 text-muted"></i>
                @if ($status)
                    <p class="mt-3 mb-0 text-muted">You have no {{ str_replace('_', ' ', $status) }} tasks.</p>
                @else
                    <h2 class="h5 mt-3">No tasks yet</h2>
                    <p class="text-muted">Every task belongs to a project. Add a task and choose its project.</p>
                    <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> Add your first task
                    </a>
                @endif
            </div>
        </div>
    @else
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Title</th>
                            <th>Project</th>
                            <th>Status</th>
                            <th>Categories</th>
                            <th>Due Date</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tasks as $task)
                            <tr>
                                <td><a href="{{ route('tasks.show', $task) }}" class="fw-semibold">{{ $task->title }}</a></td>
                                <td><a href="{{ route('projects.show', $task->project) }}" class="text-muted">{{ $task->project->name }}</a></td>
                                <td><x-status-badge :status="$task->status" /></td>
                                <td>
                                    @foreach ($task->categories as $category)
                                        <span class="badge text-bg-info">{{ $category->name }}</span>
                                    @endforeach
                                </td>
                                <td><x-due-date :task="$task" /></td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="d-inline"
                                          onsubmit="return confirm('Delete this task? This cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $tasks->links() }}
        </div>
    @endif
@endsection
