<x-app-layout>
    <x-slot name="header">
        <div>
            <span class="badge rounded-pill role-badge px-3 py-2 mb-2">Student dashboard</span>
            <h1 class="h2 section-title mb-1">Welcome back, {{ $user->name }}</h1>
            <p class="text-body-secondary mb-0">Your study space is ready with the essentials for student access.</p>
        </div>
    </x-slot>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="dashboard-card p-4 h-100">
                <div class="small text-uppercase text-body-secondary fw-semibold mb-2">Role</div>
                <div class="metric-number">01</div>
                <h2 class="h4">Student access</h2>
                <p class="text-body-secondary mb-0">You can reach student-only routes and manage your profile details here.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="dashboard-card p-4 h-100">
                <div class="small text-uppercase text-body-secondary fw-semibold mb-2">Profile</div>
                <div class="metric-number">{{ $user->avatar ? '90%' : '75%' }}</div>
                <h2 class="h4">Completion</h2>
                <p class="text-body-secondary mb-0">Add an avatar and keep your email current to complete your account.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="dashboard-card p-4 h-100">
                <div class="small text-uppercase text-body-secondary fw-semibold mb-2">Security</div>
                <div class="metric-number">24/7</div>
                <h2 class="h4">Protected routes</h2>
                <p class="text-body-secondary mb-0">Role middleware keeps this dashboard limited to student accounts.</p>
            </div>
        </div>
        <div class="col-12">
            <div class="profile-card p-4 p-lg-5">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
                    <div>
                        <h2 class="h3 mb-1">Quick actions</h2>
                        <p class="text-body-secondary mb-0">Use these shortcuts to move around your account.</p>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary">Update profile</a>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="soft-panel p-4 h-100">
                            <h3 class="h5">Account information</h3>
                            <p class="text-body-secondary mb-2">Review your personal details and upload an avatar.</p>
                            <a href="{{ route('profile.edit') }}" class="text-decoration-none">Open profile settings</a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="soft-panel p-4 h-100">
                            <h3 class="h5">Password management</h3>
                            <p class="text-body-secondary mb-2">Keep your password strong and up to date.</p>
                            <a href="{{ route('profile.edit') }}" class="text-decoration-none">Change password</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
