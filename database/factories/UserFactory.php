<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'role_id' => \App\Models\Role::first()?->id ?? (static function() {
                \App\Models\Role::create(['id' => \App\Models\Role::ADMIN, 'name' => 'Administrator']);
                \App\Models\Role::create(['id' => \App\Models\Role::FRONT_OFFICE, 'name' => 'Front Office']);
                \App\Models\Role::create(['id' => \App\Models\Role::HOUSEKEEPING, 'name' => 'Housekeeping']);
                \App\Models\Role::create(['id' => \App\Models\Role::FOOD_BEVERAGE, 'name' => 'Food & Beverage']);
                return \App\Models\Role::FRONT_OFFICE;
            })(),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
