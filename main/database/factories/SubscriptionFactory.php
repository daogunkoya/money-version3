<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\User;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Subscription>
 */
class SubscriptionFactory extends Factory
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
            'start_at' => $this->faker->date(),
            'ref' => $this->faker->unique()->randomNumber(),
            'amount' => $this->faker->randomNumber(),
            'payment_mode' => $this->faker->randomElement(['card', 'bank', 'cash', 'others']),
            'others' => $this->faker->randomNumber(),
            'paid' => 1,
            'months_duration' => $this->faker->randomNumber(),
            'notice' => $this->faker->randomNumber(),
        ];
    }
}
