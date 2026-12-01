@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
    <h1 class="h3 mb-4">Edit Task</h1>

    <div class="card shadow-sm" style="max-width: 720px;">
        <div class="card-body">
            <form method="POST" action="{{ route('tasks.update', $task) }}">
                @csrf
                @method('PUT')
                @include('tasks._form')

                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="{{ route('tasks.show', $task) }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
@endsection
