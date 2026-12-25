<?php

namespace Database\Factories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'username' => fake()->unique()->userName(),
            'password' => static::$password ??= Hash::make('password'),
            'fullname' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'role_id' => null,
        ];
    }

    public function admin(): static
    {
        return $this->state(function () {
            $roleId = Role::where('role_name', 'admin')->value('id');

            if (! $roleId) {
                $roleId = Role::create([
                    'role_name' => 'admin',
                    'description' => 'Administrator sistem',
                ])->id;
            }

            return ['role_id' => $roleId];
        });
    }
}
