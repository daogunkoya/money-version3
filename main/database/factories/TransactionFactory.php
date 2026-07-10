<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Receiver;
use App\User;
use App\AgentCustomer;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $user = User::factory()->create();
        return [
            'receipt_number' => str_random(6).$user->id,
            'receiver_phone' => $this->faker->unique()->phoneNumber(),
            'type' => $this->faker->randomElement(['agent', 'customer']),
            'user_id' => $user->id,
            'sender_id' => AgentCustomer::factory()->create(),
            'receiver_id' => Receiver::factory()->create(),
            'amount' => $this->faker->randomNumber(),
            'commission' => $this->faker->randomNumber(),
            'agent_commission' => $this->faker->randomNumber(),
            'exchange_rate' => $this->faker->randomNumber(),
            'currency_id' => $this->faker->randomNumber(),
            'currency_income' => $this->faker->randomNumber(),
            'bou_rate' => $this->faker->randomNumber(),
            'sold_rate' => $this->faker->randomNumber(),
            'note' => $this->faker->randomNumber(),
            'status' => $this->faker->randomElement(['pending', 'paid', 'susepended']),
            'agent_payment_id' => $this->faker->randomNumber(),
        ];
    }
}
