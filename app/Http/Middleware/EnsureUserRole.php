<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

abstract class EnsureUserRole
{
    protected UserRole $role;

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        abort_if(! $user || ! $user->hasRole($this->role), Response::HTTP_FORBIDDEN);

        return $next($request);
    }
}
