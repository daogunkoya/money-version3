<?php
use App\User;
use App\AgentCustomer;
use App\Transaction;
use App\Receiver;
use App\Subscription;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// Helper to act as different users
// function actingAsUser(string $type): User {
//     $user = User::factory()->create(['type' => $type]);
//     actingAs($user);
//     return $user;
// }

it('shows data for admin or manager', function () {

    $user = User::factory()->create(['type' => 'admin']);
    $this->actingAs($user);

    //$admin = actingAsUser('admin');

    AgentCustomer::factory()->count(12)->create();
    Transaction::factory()->count(12)->create();
    Subscription::factory()->create();

    $response = $this->get(route('members.home')); // adjust route name if needed

    $response
            ->assertViewIs('landing_page')
             ->assertViewHasAll([
                 'customers',
                 'transactions',
                 'receivers',
                 'subscription',
             ]);

    expect($response->viewData('customers'))->toHaveCount(10);
    expect($response->viewData('transactions'))->toHaveCount(10);
    expect($response->viewData('receivers'))->toBe([]);
});

it('shows data for agent', function () {
    $agent = User::factory()->create(['type' => 'agent']);
    $this->actingAs($agent);

    AgentCustomer::factory()->count(15)->create(['user_id' => $agent->id]);
    Transaction::factory()->count(15)->create(['user_id' => $agent->id]);
    Subscription::factory()->create();

    $response = $this->get(route('members.home'));

    $response->assertViewIs('landing_page')
             ->assertViewHasAll([
                 'customers',
                 'transactions',
                 'receivers',
                 'subscription',
             ]);

    expect($response->viewData('customers'))->toHaveCount(10);
    expect($response->viewData('transactions'))->toHaveCount(10);
    expect($response->viewData('receivers'))->toBe([]);
});

it('shows data for customer', function () {
    $customer = User::factory()->create(['type' => 'agent']);
    $this->actingAs($customer);

    Receiver::factory()->count(15)->create(['user_id' => $customer->id]);
    Transaction::factory()->count(15)->create(['user_id' => $customer->id]);
    Subscription::factory()->create();

    $response = $this->get(route('members.home'));

    $response->assertViewIs('landing_page')
             ->assertViewHasAll([
                 'customers',
                 'transactions',
                 'receivers',
                 'subscription',
             ]);

    expect($response->viewData('customers'))->toHaveCount(0);
    expect($response->viewData('transactions'))->toHaveCount(10);
    expect($response->viewData('receivers'))->toHaveCount(0);
});
