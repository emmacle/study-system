<?php

namespace Database\Factories;

use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Group>
 */
class GroupFactory extends Factory
{
    protected $model = Group::class;

    public function configure(): static
    {
        return $this->afterCreating(function (Group $group): void {
            $group->members()->syncWithoutDetaching([
                $group->creator_id => ['role' => \App\Models\GroupUser::ROLE_ADMIN],
            ]);
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'creator_id' => User::factory()->student(),
            'name' => fake()->unique()->words(3, true),
            'description' => fake()->paragraph(),
            'is_private' => false,
        ];
    }

    public function private(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_private' => true,
        ]);
    }
}
