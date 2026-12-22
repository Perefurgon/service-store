<?php

namespace Database\Factories;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<User> */
class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'username' => fake()->unique()->lexify('user_??????'),
            'email' => fake()->unique()->safeEmail(),
            'password' => 'password',
        ];
    }

    /** Пользователь с правами администратора: User::factory()->admin()->create(). */
    public function admin(): static
    {
        return $this->afterCreating(
            fn (User $user) => $user->roles()->attach(Role::firstOrCreate(['name' => Role::ADMIN])));
    }
}
