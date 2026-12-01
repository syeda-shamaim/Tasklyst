@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')
    <h1 class="h3 mb-4">Edit Category</h1>

    <div class="card shadow-sm" style="max-width: 480px;">
        <div class="card-body">
            <form method="POST" action="{{ route('categories.update', $category) }}">
                @csrf
                @method('PUT')
                @include('categories._form')

                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="{{ route('categories.index') }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
@endsection
