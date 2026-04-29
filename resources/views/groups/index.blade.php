<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="h2 section-title mb-1">Group Study</h1>
            <p class="text-body-secondary mb-0">Create, join, and manage study groups with other members.</p>
        </div>
    </x-slot>

    <div class="d-flex flex-column gap-4">
        <div class="profile-card p-4 p-lg-5">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
                <div>
                    <h2 class="h4 mb-1">Your groups</h2>
                    <p class="text-body-secondary mb-0">Every group you belong to appears here.</p>
                </div>

                @if ($canCreateGroups)
                    <a href="{{ route('groups.create') }}" class="btn btn-primary">Create study group</a>
                @else
                    <span class="text-body-secondary small">Only students and tutors can create groups.</span>
                @endif
            </div>

            @if ($memberGroups->isEmpty())
                <div class="soft-panel p-4">
                    <p class="mb-0 text-body-secondary">You have not joined any study groups yet.</p>
                </div>
            @else
                <div class="row g-3">
                    @foreach ($memberGroups as $group)
                        <div class="col-12 col-lg-6">
                            <div class="dashboard-card p-4 h-100">
                                <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                                    <div>
                                        <h3 class="h5 mb-1">{{ $group->name }}</h3>
                                        <p class="text-body-secondary mb-0">{{ \Illuminate\Support\Str::limit($group->description, 120) }}</p>
                                    </div>
                                    <span class="badge {{ $group->pivot->role === \App\Models\GroupUser::ROLE_ADMIN ? 'text-bg-dark' : 'text-bg-light' }}">
                                        {{ ucfirst($group->pivot->role) }}
                                    </span>
                                </div>

                                <div class="small text-body-secondary mb-3">
                                    {{ $group->is_private ? 'Private group' : 'Public group' }} ·
                                    {{ $group->members_count }} {{ \Illuminate\Support\Str::plural('member', $group->members_count) }} ·
                                    Created by {{ $group->creator->name }}
                                </div>

                                <a href="{{ route('groups.show', $group) }}" class="btn btn-outline-primary btn-sm">Open group</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="profile-card p-4 p-lg-5">
            <div class="mb-4">
                <h2 class="h4 mb-1">Discover public groups</h2>
                <p class="text-body-secondary mb-0">Join any public study group you are not already part of.</p>
            </div>

            @if ($discoverGroups->isEmpty())
                <div class="soft-panel p-4">
                    <p class="mb-0 text-body-secondary">No public groups are available to join right now.</p>
                </div>
            @else
                <div class="row g-3">
                    @foreach ($discoverGroups as $group)
                        <div class="col-12 col-lg-6">
                            <div class="dashboard-card p-4 h-100">
                                <h3 class="h5 mb-2">{{ $group->name }}</h3>
                                <p class="text-body-secondary">{{ \Illuminate\Support\Str::limit($group->description, 140) }}</p>
                                <div class="small text-body-secondary mb-3">
                                    {{ $group->members_count }} {{ \Illuminate\Support\Str::plural('member', $group->members_count) }} ·
                                    Created by {{ $group->creator->name }}
                                </div>

                                <form method="POST" action="{{ route('groups.join', $group) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-primary btn-sm">Join group</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
