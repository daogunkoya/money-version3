<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\User;
use App\AgentCustomer;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Receiver>
 */
class ReceiverFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'fname' => $this->faker->firstName(),
            'lname' => $this->faker->lastName(),
            'user_id' => User::factory()->create()->id,
            'sender_id' => AgentCustomer::factory()->create()->id,
            'phone' => $this->faker->unique()->phoneNumber(),
            'bank' => $this->faker->randomElement(['mtn', 'airtel', 'zain', 'etisalat']),
            'transfer_type' => $this->faker->randomElement(['mtn', 'airtel', 'zain', 'etisalat']),
            'identity_type' => $this->faker->randomElement(['nuban', 'nuban', 'nuban']),
            'account_number' => $this->faker->unique()->randomNumber(),
        ];
    }
}
