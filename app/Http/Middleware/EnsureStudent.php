<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;

class EnsureStudent extends EnsureUserRole
{
    protected UserRole $role = UserRole::STUDENT;
}
