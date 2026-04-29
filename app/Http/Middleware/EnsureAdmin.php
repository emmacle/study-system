<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;

class EnsureAdmin extends EnsureUserRole
{
    protected UserRole $role = UserRole::ADMIN;
}
