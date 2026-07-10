<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Address>
 */
class AddressFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'postcode' => $this->faker->postcode(),
            'town' => $this->faker->city(),
            'county' => $this->faker->state(),
            'country' => 'UK',
            'address' => $this->faker->streetAddress(),
            'user_id' => 'null',
        ];
    }
}
