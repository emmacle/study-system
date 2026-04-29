<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <main class="min-vh-100 d-flex align-items-center py-5">
            <div class="container">
                <div class="row align-items-center g-4">
                    <div class="col-12 col-lg-6">
                        <div class="hero-card p-4 p-lg-5">
                            <span class="badge rounded-pill role-badge px-3 py-2 mb-3">Laravel + Bootstrap</span>
                            <h1 class="display-5 fw-bold section-title mb-3">A role-aware study system for students, tutors, and admins.</h1>
                            <p class="lead text-body-secondary mb-4">Sign in to manage learning workflows, access the right dashboard, and keep your profile in sync.</p>
                            <div class="d-flex flex-column flex-sm-row gap-3">
                                @auth
                                    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">Open dashboard</a>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Log in</a>
                                    <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">Create account</a>
                                @endauth
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-6">
                        <div class="hero-card hero-tint p-4 p-lg-5">
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="dashboard-card p-4 h-100">
                                        <div class="small text-uppercase text-body-secondary fw-semibold mb-2">Students</div>
                                        <div class="metric-number">01</div>
                                        <p class="mb-0 text-body-secondary">Track learning tasks and keep profile details updated.</p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="dashboard-card p-4 h-100">
                                        <div class="small text-uppercase text-body-secondary fw-semibold mb-2">Tutors</div>
                                        <div class="metric-number">02</div>
                                        <p class="mb-0 text-body-secondary">Review teaching activity with a dedicated dashboard space.</p>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="dashboard-card p-4">
                                        <div class="small text-uppercase text-body-secondary fw-semibold mb-2">Admins</div>
                                        <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
                                            <p class="mb-0 text-body-secondary">Secure role middleware keeps each route protected and redirects users to the correct dashboard right after authentication.</p>
                                            <span class="badge text-bg-light align-self-start">Role-based access active</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </body>
</html>
