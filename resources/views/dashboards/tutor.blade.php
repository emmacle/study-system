<x-app-layout>
    <x-slot name="header">
        <div>
            <span class="badge rounded-pill role-badge px-3 py-2 mb-2">Tutor dashboard</span>
            <h1 class="h2 section-title mb-1">Tutor workspace</h1>
            <p class="text-body-secondary mb-0">A dedicated landing page for tutor-level access and navigation.</p>
        </div>
    </x-slot>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="dashboard-card p-4 h-100">
                <div class="small text-uppercase text-body-secondary fw-semibold mb-2">Role</div>
                <div class="metric-number">02</div>
                <h2 class="h4">Tutor access</h2>
                <p class="text-body-secondary mb-0">Only tutor accounts can open this dashboard and the related route group.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="dashboard-card p-4 h-100">
                <div class="small text-uppercase text-body-secondary fw-semibold mb-2">Focus</div>
                <div class="metric-number">08</div>
                <h2 class="h4">Mentoring slots</h2>
                <p class="text-body-secondary mb-0">Use this area as the home for future tutoring schedules and learner support tools.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="dashboard-card p-4 h-100">
                <div class="small text-uppercase text-body-secondary fw-semibold mb-2">Status</div>
                <div class="metric-number">100%</div>
                <h2 class="h4">Role guard active</h2>
                <p class="text-body-secondary mb-0">Students and admins are blocked from tutor-only pages unless their role changes.</p>
            </div>
        </div>
        <div class="col-12">
            <div class="profile-card p-4 p-lg-5">
                <h2 class="h3 mb-3">What this dashboard is ready for</h2>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="soft-panel p-4 h-100">
                            <h3 class="h5">Student guidance</h3>
                            <p class="mb-0 text-body-secondary">A clear route home for future tutoring and assessment features.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="soft-panel p-4 h-100">
                            <h3 class="h5">Profile control</h3>
                            <p class="mb-0 text-body-secondary">Tutors can manage their account details and optional avatar from profile settings.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="soft-panel p-4 h-100">
                            <h3 class="h5">Scalable routing</h3>
                            <p class="mb-0 text-body-secondary">The tutor route group is isolated and ready for more modules.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
