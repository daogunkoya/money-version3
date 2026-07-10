<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Model>
 */
class AgentCustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->create()->id,
            'fname' => $this->faker->firstName(),
            'lname' => $this->faker->lastName(),
            'mname' => $this->faker->name(),
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'mobile' => $this->faker->unique()->phoneNumber(),
            'phone' => $this->faker->unique()->phoneNumber(),
            'dob' => $this->faker->date(),
            'address' => $this->faker->address(),
            'postcode' => $this->faker->postcode(),
            'title' => $this->faker->title(),
            'currency_id' => $this->faker->unique()->randomNumber(),
            'address_id' => $this->faker->unique()->randomNumber(),
            'photo_id' => $this->faker->unique()->randomNumber(),
        ];
    }

    public function addAddress(): static
    {
        return $this->state(fn (array $attributes) => [
            'address' => $this->faker->streetAddress(),
            'number' => $this->faker->buildingNumber(),
            'town' => $this->faker->city(),
            'county' => $this->faker->state(),
            'country' => 'UK',
            'postcode' => $this->faker->postcode(),
            'search' => '',
        ]);
    }
}
