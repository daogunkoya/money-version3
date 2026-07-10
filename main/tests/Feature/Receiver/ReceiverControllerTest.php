<?php

use App\User;
use App\Receiver;
use App\AgentCustomer;


it('shows list of receiver for a customer', function () {
    $customer = User::factory()
        ->create(['type' => 'customer']);

    $receivers = Receiver::factory()->count(15)->create(['user_id' => $customer->id, 'sender_id' => $customer->id]);



    $this->actingAs($customer)
        ->get(route('receivers.sender', $customer->id))
        ->assertOk()
        ->assertViewIs('receivers.index');


    expect(Receiver::all())->toHaveCount(15);
    expect(Receiver::first()->user_id)->toEqual($customer->id);
});


it('shows list of receiver for an agent', function () {
    $agent = User::factory()
        ->create(['type' => 'agent']);

    $sender = AgentCustomer::factory()->create(['user_id' => $agent->id]);

    $receivers = Receiver::factory()->count(15)->create(['user_id' => $agent->id, 'sender_id' => $sender->id]);

    $this->actingAs($agent)
        ->get(route('receivers.sender', $sender->id))
        ->assertOk()
        ->assertViewIs('receivers.index');

    expect(Receiver::all())->toHaveCount(15);
    expect(Receiver::first()->sender_id)->toEqual($sender->id);
});


it('agent can open a create page for a new receiver', function () {
    $agent = User::factory()
        ->create(['type' => 'agent']);

    $sender = AgentCustomer::factory()->create(['user_id' => $agent->id]);

    $this->actingAs($agent)
        ->get(route('receivers.create', $sender->id))
        ->assertOk()
        ->assertViewIs('receivers.create');
});


it(' create a new receiver with store by an agent', function () {
    $agent = User::factory()
        ->create(['type' => 'agent']);

    $sender = AgentCustomer::factory()->create(['user_id' => $agent->id]);  
    
    $receivery = Receiver::factory()->make(['user_id' => $agent->id, 'sender_id' => $sender->id])->toArray();

    $this->actingAs($agent)
        ->post(route('receivers.store', $sender->id), $receivery)
        ->assertRedirect(route('receivers.sender', $sender->id));

    expect(Receiver::all())->toHaveCount(1);
    expect(Receiver::first())->toMatchArray($receivery);

});

it(' update a receiver with update by an agent', function () {
    $agent = User::factory()
        ->create(['type' => 'agent']);

    $sender = AgentCustomer::factory()->create(['user_id' => $agent->id]);

    $receiver = Receiver::factory()->create(['user_id' => $agent->id, 'sender_id' => $sender->id]);

    $receivery = Receiver::factory()->make(['user_id' => $agent->id, 'sender_id' => $sender->id])->toArray();

    $this->actingAs($agent)
        ->put(route('receivers.update', $receiver->id), $receivery)
        ->assertRedirect(route('receivers.sender', $sender->id));

    expect(Receiver::all())->toHaveCount(1);
    expect(Receiver::first())->toMatchArray($receivery);
});