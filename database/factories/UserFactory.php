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
        $firstName = fake()->firstName();
        $lastName = fake()->lastName();

        return [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'name' => "{$firstName} {$lastName}",
            'gender' => fake()->randomElement(['male', 'female']),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '+961' . fake()->unique()->numberBetween(1000000, 9999999),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'user',
            'user_type' => 'customer',
            'whatsapp_verified' => true,
            'profile_completed' => true,
            'dob' => fake()->dateTimeBetween('-60 years', '-18 years')->format('Y-m-d'),
            'city' => 'Beirut',
            'country' => 'Lebanon',
            'id_type' => 'national_id',
            'id_number' => fake()->unique()->numerify('ID######'),
            'id_front_path' => 'test/id-front.jpg',
            'status' => 'active',
            'balance' => 1000,
            'balance_lbp' => 0,
            'preferred_currency' => 'USD',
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

    public function whatsappUnverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'whatsapp_verified' => false,
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
            'user_type' => null,
        ]);
    }
}
