<?php

namespace Tests\Feature;

use App\Models\Group;
use App\Models\GroupUser;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GroupStudyTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_group(): void
    {
        $user = User::factory()->student()->create();

        $response = $this->actingAs($user)->post('/groups', [
            'name' => 'Algorithms Circle',
            'description' => 'A weekly group focused on algorithms and problem solving.',
            'is_private' => '1',
        ]);

        $group = Group::first();

        $response->assertRedirect(route('groups.show', $group, false));

        $this->assertDatabaseHas('groups', [
            'name' => 'Algorithms Circle',
            'creator_id' => $user->id,
            'is_private' => 1,
        ]);

        $this->assertDatabaseHas('group_user', [
            'group_id' => $group->id,
            'user_id' => $user->id,
            'role' => GroupUser::ROLE_ADMIN,
        ]);
    }

    public function test_user_can_join_group(): void
    {
        $creator = User::factory()->tutor()->create();
        $user = User::factory()->student()->create();
        $group = Group::factory()->create([
            'creator_id' => $creator->id,
        ]);

        $response = $this->actingAs($user)->post(route('groups.join', $group, false));

        $response->assertRedirect(route('groups.show', $group, false));

        $this->assertDatabaseHas('group_user', [
            'group_id' => $group->id,
            'user_id' => $user->id,
            'role' => GroupUser::ROLE_MEMBER,
        ]);
    }

    public function test_user_cannot_join_same_group_twice(): void
    {
        $creator = User::factory()->student()->create();
        $user = User::factory()->tutor()->create();
        $group = Group::factory()->create([
            'creator_id' => $creator->id,
        ]);

        $this->actingAs($user)->post(route('groups.join', $group, false));

        $response = $this->actingAs($user)->post(route('groups.join', $group, false));

        $response
            ->assertRedirect(route('groups.index', absolute: false))
            ->assertSessionHas('error');

        $this->assertSame(
            1,
            GroupUser::query()
                ->where('group_id', $group->id)
                ->where('user_id', $user->id)
                ->count(),
        );
    }

    public function test_non_members_cannot_access_group_page(): void
    {
        $creator = User::factory()->student()->create();
        $outsider = User::factory()->student()->create();
        $group = Group::factory()->create([
            'creator_id' => $creator->id,
        ]);

        $this->actingAs($outsider)
            ->get(route('groups.show', $group, false))
            ->assertForbidden();
    }
}
