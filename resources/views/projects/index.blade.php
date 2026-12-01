@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Projects</h1>
        <a href="{{ route('projects.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New Project</a>
    </div>

    {{-- Status filter (uses the completed() / pending() scopes in the controller) --}}
    <div class="btn-group mb-3">
        <a href="{{ route('projects.index') }}"
           class="btn btn-outline-secondary btn-sm {{ ! $status ? 'active' : '' }}">All</a>
        <a href="{{ route('projects.index', ['status' => 'pending']) }}"
           class="btn btn-outline-secondary btn-sm {{ $status === 'pending' ? 'active' : '' }}">Pending</a>
        <a href="{{ route('projects.index', ['status' => 'completed']) }}"
           class="btn btn-outline-secondary btn-sm {{ $status === 'completed' ? 'active' : '' }}">Completed</a>
    </div>

    @if ($projects->isEmpty())
        {{-- Friendly empty state --}}
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-folder2-open display-5 text-muted"></i>
                @if ($status)
                    <p class="mt-3 mb-0 text-muted">You have no {{ $status }} projects.</p>
                @else
                    <h2 class="h5 mt-3">No projects yet</h2>
                    <p class="text-muted">A project groups related tasks together, like "Website Redesign".</p>
                    <a href="{{ route('projects.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> Create your first project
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
                            <th>Name</th>
                            <th>Status</th>
                            <th style="min-width: 160px;">Progress</th>
                            <th>Created</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($projects as $project)
                            <tr>
                                <td><a href="{{ route('projects.show', $project) }}" class="fw-semibold">{{ $project->name }}</a></td>
                                <td><x-status-badge :status="$project->status" /></td>
                                <td><x-progress :done="$project->completed_tasks_count" :total="$project->tasks_count" /></td>
                                <td class="text-nowrap">{{ $project->created_at->format('M d, Y') }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form method="POST" action="{{ route('projects.destroy', $project) }}" class="d-inline"
                                          onsubmit="return confirm('Delete this project and all of its tasks? This cannot be undone.')">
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
            {{ $projects->links() }}
        </div>
    @endif
@endsection
