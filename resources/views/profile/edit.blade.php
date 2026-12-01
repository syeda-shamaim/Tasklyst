@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
    <h1 class="h3 mb-4">My Profile</h1>

    <div class="card shadow-sm" style="max-width: 640px;">
        <div class="card-body">
            @if (! $profile && ! session('warning'))
                {{-- First visit: explain why this page is shown (unless the middleware already did) --}}
                <div class="alert alert-info">
                    <i class="bi bi-person-check me-1"></i>
                    <strong>Almost there!</strong> Fill in your phone and job title to start using the app.
                </div>
            @endif

            <p class="text-muted mb-4">
                Logged in as <strong>{{ $user->name }}</strong> ({{ $user->email }})
            </p>

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $profile?->phone) }}"
                           class="form-control @error('phone') is-invalid @enderror">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="job_title" class="form-label">Job Title <span class="text-danger">*</span></label>
                    <input type="text" id="job_title" name="job_title" value="{{ old('job_title', $profile?->job_title) }}"
                           class="form-control @error('job_title') is-invalid @enderror">
                    @error('job_title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="bio" class="form-label">Bio</label>
                    <textarea id="bio" name="bio" rows="4"
                              class="form-control @error('bio') is-invalid @enderror">{{ old('bio', $profile?->bio) }}</textarea>
                    @error('bio')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Save Profile</button>
            </form>
        </div>
    </div>
@endsection
