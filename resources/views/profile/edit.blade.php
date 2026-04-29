<x-app-layout>
    <x-slot name="header">
        <div>
            <span class="badge rounded-pill role-badge px-3 py-2 mb-2">{{ $user->role->label() }} account</span>
            <h1 class="h2 section-title mb-1">Profile settings</h1>
            <p class="text-body-secondary mb-0">Update your account information, password, and avatar.</p>
        </div>
    </x-slot>

    <div class="row g-4">
        <div class="col-12 col-xl-7">
            <div class="profile-card p-4 p-lg-5 h-100">
                <div class="mb-4">
                    <h2 class="h4 mb-1">Account details</h2>
                    <p class="text-body-secondary mb-0">Keep your personal details current and upload an optional avatar.</p>
                </div>

                <div class="mb-5">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <div>
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-5">
            <div class="profile-card p-4 p-lg-5">
                <div class="mb-4">
                    <h2 class="h4 mb-1">Account actions</h2>
                    <p class="text-body-secondary mb-0">Manage your access and permanently delete your account if needed.</p>
                </div>

                <div class="soft-panel p-4 mb-4">
                    <div class="small text-uppercase text-body-secondary fw-semibold mb-2">Current role</div>
                    <div class="d-flex align-items-center justify-content-between gap-3">
                        <div>
                            <div class="h5 mb-1">{{ $user->role->label() }}</div>
                            <p class="text-body-secondary mb-0">Role-based routing is active for your dashboard and protected pages.</p>
                        </div>
                        <span class="badge rounded-pill role-badge px-3 py-2">{{ strtoupper($user->role->value) }}</span>
                    </div>
                </div>

                <div>
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
