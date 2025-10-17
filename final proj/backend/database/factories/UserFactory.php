<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name'         => $this->faker->name(),
            'employee_id'  => 'EMP-' . $this->faker->unique()->numberBetween(1000, 9999),
            'email'        => $this->faker->unique()->safeEmail(),
            'phone_number' => $this->faker->phoneNumber(),
            'address'      => $this->faker->address(),
            'role'         => $this->faker->randomElement(['admin']),
            'hire_date'    => $this->faker->date(),
            'email_verified_at' => now(),
            'password'     => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
