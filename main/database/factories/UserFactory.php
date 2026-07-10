<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use App\Enum\UserType;


/**
 * @extends Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => fn () => Hash::make('password'), // Lazy-evaluated
            'fname' => fake()->firstName(),
            'lname' => fake()->lastName(),
            'mname' => fake()->firstName(),
            'phone' => fake()->unique()->phoneNumber(),
            'mobile' => fake()->unique()->phoneNumber(),
            'photo_id' => fake()->randomNumber(),
            'address_id' => fake()->randomNumber(),
            'currency_id' => fake()->randomNumber(),
            'is_active' => fake()->randomElement([0, 1, 2]),
            'dob' => fake()->date(),
            'title' => fake()->title(),
            'credit' => fake()->randomNumber(),
            'type' => fake()->randomElement(['admin', 'manager', 'agent', 'customer']),
        ];
    }


    public function admin()
    {
        return $this->state([
            'type' => UserType::ADMIN,
        ]);
    }

    public function agent()
    {
        return $this->state([
            'type' => UserType::AGENT,
        ]);
    }
}
