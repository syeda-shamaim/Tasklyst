@extends('layouts.app')

@section('title', 'New Task')

@section('content')
    <h1 class="h3 mb-4">New Task</h1>

    @if ($projects->isEmpty())
        {{-- A task must belong to a project, so the user needs a project first --}}
        <div class="alert alert-info">
            You need a project before you can add tasks.
            <a href="{{ route('projects.create') }}">Create a project</a>.
        </div>
    @else
        <div class="card shadow-sm" style="max-width: 720px;">
            <div class="card-body">
                <form method="POST" action="{{ route('tasks.store') }}">
                    @csrf
                    @include('tasks._form')

                    <button type="submit" class="btn btn-primary">Create Task</button>
                    <a href="{{ route('tasks.index') }}" class="btn btn-link">Cancel</a>
                </form>
            </div>
        </div>
    @endif
@endsection
