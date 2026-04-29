<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="h2 section-title mb-1">Manage Group</h1>
            <p class="text-body-secondary mb-0">Only group admins can update these settings.</p>
        </div>
    </x-slot>

    <div class="profile-card p-4 p-lg-5">
        <form method="POST" action="{{ route('groups.update', $group) }}" class="row g-3">
            @csrf
            @method('PATCH')

            <div class="col-12">
                <label for="name" class="form-label fw-semibold">Group name</label>
                <input id="name" name="name" type="text" value="{{ old('name', $group->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="description" class="form-label fw-semibold">Description</label>
                <textarea id="description" name="description" rows="5" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $group->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <div class="form-check">
                    <input id="is_private" name="is_private" type="checkbox" value="1" class="form-check-input" {{ old('is_private', $group->is_private) ? 'checked' : '' }}>
                    <label for="is_private" class="form-check-label">Private group</label>
                </div>
            </div>

            <div class="col-12 d-flex gap-3">
                <button type="submit" class="btn btn-primary">Save changes</button>
                <a href="{{ route('groups.show', $group) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>
