<?php

namespace App\Enums;

enum UserRole: string
{
    case STUDENT = 'student';
    case TUTOR = 'tutor';
    case ADMIN = 'admin';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function dashboardRouteName(): string
    {
        return match ($this) {
            self::STUDENT => 'student.dashboard',
            self::TUTOR => 'tutor.dashboard',
            self::ADMIN => 'admin.dashboard',
        };
    }
}
