<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_redirects_users_to_their_role_dashboard(): void
    {
        $student = User::factory()->student()->create();
        $tutor = User::factory()->tutor()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($student)
            ->get('/dashboard')
            ->assertRedirect(route('student.dashboard', absolute: false));

        auth()->logout();

        $this->actingAs($tutor)
            ->get('/dashboard')
            ->assertRedirect(route('tutor.dashboard', absolute: false));

        auth()->logout();

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertRedirect(route('admin.dashboard', absolute: false));
    }

    public function test_guests_are_redirected_when_attempting_to_access_protected_dashboards(): void
    {
        $this->get('/student/dashboard')->assertRedirect(route('login', absolute: false));
        $this->get('/tutor/dashboard')->assertRedirect(route('login', absolute: false));
        $this->get('/admin/dashboard')->assertRedirect(route('login', absolute: false));
    }

    public function test_users_cannot_access_dashboards_for_other_roles(): void
    {
        $student = User::factory()->student()->create();
        $tutor = User::factory()->tutor()->create();

        $this->actingAs($student)
            ->get('/tutor/dashboard')
            ->assertForbidden();

        auth()->logout();

        $this->actingAs($tutor)
            ->get('/admin/dashboard')
            ->assertForbidden();
    }
}
