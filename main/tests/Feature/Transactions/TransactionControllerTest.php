<?php

use App\AgentCustomer;
use App\User;
use App\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Enum\UserType;
use Illuminate\Database\Eloquent\Factories\Sequence;
use App\Receiver;
use App\Setting_transaction;

uses(RefreshDatabase::class);

// Setup before each test
beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
    $this->actingAs($this->admin);
});


it('shows transactions for admin user', function () {

    $transactionCount = 12;


    // Create transactions belonging to admin (if applicable to your data model)
    Transaction::factory()->count($transactionCount)->create([
        'user_id' => $this->admin->id,
        'type' => UserType::ADMIN->value,  // or whatever type your Transaction expects
    ]);


    $response = $this->get(route('transactions.index'));

    $response->assertOk()
        ->assertViewIs('transactions.index')
        ->assertViewHas('transactions');

    $transactions = $response->viewData('transactions');

    expect($transactions)->toHaveCount($transactionCount);

    // Extra: Check that first transaction actually belongs to admin
    expect($transactions->first()->user_id)->toEqual($this->admin->id);
});

it('test customer can not see all transactions', function () {
    $customer = User::factory()->create(['type' => 'customer']);
    $this->actingAs($customer);

    $transactions = Transaction::factory()->count(20)->create( new Sequence(
        ['type' => UserType::AGENT->value],
        ['type' => UserType::CUSTOMER->value, 'user_id' => $customer->id],
        ['type' => UserType::AGENT->value],
        ['type' => UserType::CUSTOMER->value, 'user_id' => $customer->id],));
       

    $response = $this->get(route('transactions.index'));
    $response->assertOk()
        ->assertViewIs('transactions.index')
        ->assertViewHas('transactions');

    $transactions = $response->viewData('transactions');

    expect($transactions)->toHaveCount(10);
    expect($transactions->first()->user_id)->toEqual($customer->id);

});

    it('creates a transaction via form POST wiithout card payment', function () {

        $setting = Setting_transaction::factory()->create(['cap_transaction' => 0, 'allow_credit' => 0]);

        $agent = User::factory()->create(['type' => 'agent', 'credit' => 999999, 'is_active' => 1]);
        $sender = AgentCustomer::factory()->create(['user_id' => $agent->id]);
        $receiver = Receiver::factory()->create(['user_id' => $agent->id, 'sender_id' => $sender->id]);


        $this->actingAs($agent);
    
        $payload = transactionPayload($agent);

        //dd($payload);
    
        $payload['sender_id'] = $sender->id;
        $payload['receiver_id'] = $receiver->id;
        $payload['receiver_fname'] = $receiver->fname;
        $payload['receiver_lname'] = $receiver->lname;
        $payload['allow_payment'] = 0;
        $payload['type'] = UserType::AGENT->value;


       // dd($payload);
    
        $response = $this->post(route('transactions.store'), $payload);
        $response->assertRedirect('/transactions');
    
       // Assert transaction created in DB
        $this->assertDatabaseHas(Transaction::class, [
            'user_id' => $agent->id,
            'type' => UserType::AGENT->value,
            'amount' => $payload['amount'],

        ]);
    });

    it('update transaction via PATCH', function () {



    $agent = User::factory()->create();
    $receiver = Receiver::factory()->create(['user_id' => $agent->id]);
    $transaction = Transaction::factory()->create(['user_id' => $agent->id, 'receiver_id' => $receiver->id]);

    $this->actingAs($agent);

    $payload = transactionPayload($agent);
    $payload['receiver_id'] = $receiver->id;
    $payload['receiver_fname'] = $receiver->fname;
    $payload['receiver_lname'] = $receiver->lname;
    $payload['hone'] = $receiver->phone;
    $payload['transfer_type'] = $receiver->transfer_type;
    $payload['bank'] = $receiver->bank;
    $payload['account_number'] = $receiver->account_number;
                  
    // $payload = transactionPayload($agent);
    $payload['id'] = $transaction->id;

    $response = $this->patch(route('transactions.update', $transaction->id), $payload);

    $response
    ->assertRedirect(route('transactions.index'));  // assuming you redirect after update

    expect($transaction->receiver_id)->toEqual($receiver->id);
   

});


    function transactionPayload(User $user): array
{
    $data = Transaction::factory()->make([
        'user_id' => $user->id,
        'type' => UserType::AGENT->value,
    ])->toArray();

    //$data['type'] = $data['type']->value;

    return $data;
}
