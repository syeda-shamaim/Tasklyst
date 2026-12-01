{{-- Form field shared by the "create" and "edit" category pages. --}}
<div class="mb-3">
    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
    <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" autofocus
           placeholder="e.g. Bug, Design, Urgent"
           class="form-control @error('name') is-invalid @enderror">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
