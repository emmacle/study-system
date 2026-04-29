<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <main class="min-vh-100 d-flex align-items-center py-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-10 col-lg-6 col-xl-5">
                        <div class="auth-card p-4 p-lg-5">
                            <div class="text-center mb-4">
                                <a href="{{ url('/') }}" class="text-decoration-none">
                                    <span class="badge rounded-pill role-badge px-3 py-2 mb-3">Study System</span>
                                    <h1 class="h2 section-title mb-2 text-dark">Welcome back</h1>
                                </a>
                                <p class="text-body-secondary mb-0">Sign in and keep your learning space moving.</p>
                            </div>

                            {{ $slot }}
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </body>
</html>
