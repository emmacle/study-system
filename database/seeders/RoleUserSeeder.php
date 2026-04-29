<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleUserSeeder extends Seeder
{
    /**
     * Seed role-based demo users.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Student Demo',
                'email' => 'student@study-system.test',
                'role' => UserRole::STUDENT,
            ],
            [
                'name' => 'Tutor Demo',
                'email' => 'tutor@study-system.test',
                'role' => UserRole::TUTOR,
            ],
            [
                'name' => 'Admin Demo',
                'email' => 'admin@study-system.test',
                'role' => UserRole::ADMIN,
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'role' => $userData['role'],
                    'password' => Hash::make('password123'),
                    'email_verified_at' => now(),
                ],
            );
        }
    }
}
