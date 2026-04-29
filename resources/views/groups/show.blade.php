<x-app-layout>
    <x-slot name="header">
        <div>
            <span class="badge rounded-pill role-badge px-3 py-2 mb-2">{{ $group->is_private ? 'Private' : 'Public' }}</span>
            <h1 class="h2 section-title mb-1">{{ $group->name }}</h1>
            <p class="text-body-secondary mb-0">Created by {{ $group->creator->name }} · {{ $group->members_count }} {{ \Illuminate\Support\Str::plural('member', $group->members_count) }}</p>
        </div>
    </x-slot>

    <div class="row g-4">
        <div class="col-12 col-lg-7">
            <div class="profile-card p-4 p-lg-5 h-100">
                <div class="mb-4">
                    <h2 class="h4 mb-2">Group information</h2>
                    <p class="mb-0 text-body-secondary">{{ $group->description }}</p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('groups.index') }}" class="btn btn-outline-secondary">Back to groups</a>

                    @if ($group->isAdmin($user))
                        <a href="{{ route('groups.edit', $group) }}" class="btn btn-outline-primary">Manage group</a>
                    @endif

                    <form method="POST" action="{{ route('groups.leave', $group) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Leave group</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="profile-card p-4 p-lg-5">
                <h2 class="h4 mb-3">Members</h2>

                <div class="list-group">
                    @foreach ($group->members as $member)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold">{{ $member->name }}</div>
                                <div class="small text-body-secondary">{{ $member->email }}</div>
                            </div>
                            <span class="badge {{ $member->pivot->role === \App\Models\GroupUser::ROLE_ADMIN ? 'text-bg-dark' : 'text-bg-light' }}">
                                {{ ucfirst($member->pivot->role) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
