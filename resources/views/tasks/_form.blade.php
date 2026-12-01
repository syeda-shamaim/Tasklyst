{{-- Form fields shared by the "create" and "edit" task pages. --}}
<div class="mb-3">
    <label for="project_id" class="form-label">Project <span class="text-danger">*</span></label>
    <select id="project_id" name="project_id" class="form-select @error('project_id') is-invalid @enderror">
        <option value="">-- Choose a project --</option>
        @foreach ($projects as $project)
            <option value="{{ $project->id }}" @selected(old('project_id', $task->project_id) == $project->id)>
                {{ $project->name }}
            </option>
        @endforeach
    </select>
    @error('project_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
    <input type="text" id="title" name="title" value="{{ old('title', $task->title) }}" autofocus
           placeholder="e.g. Design the home page"
           class="form-control @error('title') is-invalid @enderror">
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea id="description" name="description" rows="4"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $task->description) }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
            @foreach (\App\Models\Task::STATUSES as $status)
                <option value="{{ $status }}" @selected(old('status', $task->status) === $status)>
                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                </option>
            @endforeach
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="due_date" class="form-label">Due Date</label>
        <input type="date" id="due_date" name="due_date"
               value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}"
               class="form-control @error('due_date') is-invalid @enderror">
        @error('due_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

{{-- Category checkboxes. name="categories[]" sends an array of ids. --}}
@php
    $selectedCategories = old('categories', $task->categories->pluck('id')->all());
@endphp
<div class="mb-3">
    <label class="form-label d-block">Categories <span class="text-muted small">(optional, pick any that apply)</span></label>
    @forelse ($categories as $category)
        <div class="form-check form-check-inline">
            <input type="checkbox" id="category_{{ $category->id }}" name="categories[]"
                   value="{{ $category->id }}" class="form-check-input"
                   @checked(in_array($category->id, $selectedCategories))>
            <label for="category_{{ $category->id }}" class="form-check-label">{{ $category->name }}</label>
        </div>
    @empty
        <p class="text-muted mb-0">No categories yet. <a href="{{ route('categories.create') }}">Create one</a>.</p>
    @endforelse
    @error('categories')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
    @error('categories.*')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>
