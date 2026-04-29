<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;

class EnsureTutor extends EnsureUserRole
{
    protected UserRole $role = UserRole::TUTOR;
}
