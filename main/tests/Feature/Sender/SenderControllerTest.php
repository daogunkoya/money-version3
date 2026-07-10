<?php

use App\AgentCustomer;
use App\User;


use function Pest\Laravel\withExceptionHandling;
use function Pest\Laravel\withoutExceptionHandling;
use App\Address;

it('shows list of sender ', function () {

    $agent = User::factory()->create(['type' => 'agent']);

    $this->actingAs($agent);

    $senders = AgentCustomer::factory()->count(5)->create([
        'user_id' => $agent->id
    ]);

    $response = $this->get(route('senders.index'));
    $response->assertOk()
        ->assertViewIs('agent.customers.index')
        ->assertViewHas('senders');


        expect($senders)->toHaveCount(5);
        expect($senders->first()->user_id)->toEqual($agent->id);
    
});



it('new sender can be created', function () {
    withoutExceptionHandling();

    $agent = User::factory()->create(['type' => 'agent']);
    $payload = AgentCustomer::factory()->addAddress()->make([
        'user_id' => $agent->id
    ])->toArray();

    $response = $this->actingAs($agent)->post(route('senders.store'), $payload);
    $response->assertRedirect('/');

    $sender = AgentCustomer::where('email', $payload['email'])->latest()->first();

    expect($sender->fname)->toEqual($payload['fname']);
    expect($sender->email)->toEqual($payload['email']);
   
});


it('can update sender', function () {
withoutExceptionHandling();

    $agent = User::factory()->create(['type' => 'agent']);
    
//dump($sender->address()->first());
    $sender = AgentCustomer::factory()
    ->has(Address::factory())
    ->create([
        'user_id' => $agent->id
    ]);

    $payload = AgentCustomer::factory()
    ->addAddress()
    ->make([
        'user_id' => $agent->id,
        'email' => $sender->email,
        'fname' => "updated sender name"
    ])->toArray();

    $this->actingAs($agent)
    ->put(route('senders.update', $sender->id), $payload)
    ->assertRedirect('/');
    

    $sender = AgentCustomer::where('email', $sender->email)->latest()->first();

    expect($sender->fname)->toEqual($payload['fname']);
    expect($sender->email)->toEqual($payload['email']);
   
});


