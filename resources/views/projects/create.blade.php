@extends('layouts.app')

@section('title', 'New Project')

@section('content')
    <h1 class="h3 mb-4">New Project</h1>

    <div class="card shadow-sm" style="max-width: 720px;">
        <div class="card-body">
            <form method="POST" action="{{ route('projects.store') }}">
                @csrf
                @include('projects._form')

                <button type="submit" class="btn btn-primary">Create Project</button>
                <a href="{{ route('projects.index') }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
@endsection
