<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="h2 section-title mb-1">Create Study Group</h1>
            <p class="text-body-secondary mb-0">Start a new group and become its admin automatically.</p>
        </div>
    </x-slot>

    <div class="profile-card p-4 p-lg-5">
        <form method="POST" action="{{ route('groups.store') }}" class="row g-3">
            @csrf

            <div class="col-12">
                <label for="name" class="form-label fw-semibold">Group name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="description" class="form-label fw-semibold">Description</label>
                <textarea id="description" name="description" rows="5" class="form-control @error('description') is-invalid @enderror" required>{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <div class="form-check">
                    <input id="is_private" name="is_private" type="checkbox" value="1" class="form-check-input" {{ old('is_private') ? 'checked' : '' }}>
                    <label for="is_private" class="form-check-label">Make this group private</label>
                </div>
            </div>

            <div class="col-12 d-flex gap-3">
                <button type="submit" class="btn btn-primary">Create group</button>
                <a href="{{ route('groups.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>
