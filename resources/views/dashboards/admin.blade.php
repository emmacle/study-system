<x-app-layout>
    <x-slot name="header">
        <div>
            <span class="badge rounded-pill role-badge px-3 py-2 mb-2">Admin dashboard</span>
            <h1 class="h2 section-title mb-1">Administration center</h1>
            <p class="text-body-secondary mb-0">A protected control point for administrative access in the study system.</p>
        </div>
    </x-slot>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="dashboard-card p-4 h-100">
                <div class="small text-uppercase text-body-secondary fw-semibold mb-2">Role</div>
                <div class="metric-number">03</div>
                <h2 class="h4">Admin access</h2>
                <p class="text-body-secondary mb-0">Admins land here automatically after authentication and can access admin-only routes.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="dashboard-card p-4 h-100">
                <div class="small text-uppercase text-body-secondary fw-semibold mb-2">Security</div>
                <div class="metric-number">403</div>
                <h2 class="h4">Unauthorized blocked</h2>
                <p class="text-body-secondary mb-0">Non-admin users are stopped at the middleware layer before this page renders.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="dashboard-card p-4 h-100">
                <div class="small text-uppercase text-body-secondary fw-semibold mb-2">Scalability</div>
                <div class="metric-number">1x</div>
                <h2 class="h4">Clean route group</h2>
                <p class="text-body-secondary mb-0">The admin namespace is ready for reports, moderation, and user management screens.</p>
            </div>
        </div>
        <div class="col-12">
            <div class="profile-card p-4 p-lg-5">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="soft-panel p-4 h-100">
                            <h3 class="h5">Access overview</h3>
                            <p class="mb-0 text-body-secondary">Students and tutors are redirected to their own dashboards and cannot reach this page.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="soft-panel p-4 h-100">
                            <h3 class="h5">Account controls</h3>
                            <p class="mb-0 text-body-secondary">Admin users can still manage their own name, email, password, and avatar via profile settings.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
