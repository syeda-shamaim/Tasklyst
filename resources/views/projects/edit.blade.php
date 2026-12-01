@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')
    <h1 class="h3 mb-4">Edit Project</h1>

    <div class="card shadow-sm" style="max-width: 720px;">
        <div class="card-body">
            <form method="POST" action="{{ route('projects.update', $project) }}">
                @csrf
                @method('PUT')
                @include('projects._form')

                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="{{ route('projects.show', $project) }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
@endsection
