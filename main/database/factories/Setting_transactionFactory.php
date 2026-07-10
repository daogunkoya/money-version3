<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;



/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Model>
 */
class Setting_transactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = \App\Setting_transaction::class;
    public function definition(): array
    {
        return [
            'two_copies' => 1,
            'allow_credit' => 1,
            'send_email' => 1,
            'agentname_onreceipt' => 1,
            'cap_transaction' => 1,
            'max_transaction' => 1500,
            'allow_sms' => 1,
            'sms_email' => 1,
            'sms_hash' => 1,
            'allow_payment' => 1,
            'max_payment' => 1500,
        ];
    }
}
