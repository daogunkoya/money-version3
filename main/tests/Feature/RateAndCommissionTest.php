<?php

use App\User;
use App\Rate;
use App\Commission;
use App\Currency;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('can store a rate successfully with auto-incrementing ID', function () {
    $admin = User::factory()->create(['type' => 'admin']);
    $this->actingAs($admin);

    $currency = Currency::create([
        'code' => 'USD',
        'origin' => 'UK',
        'origin_symbol' => '£',
        'destination' => 'USA',
        'destination_symbol' => '$',
        'income_category' => 'commission',
        'status' => 1
    ]);

    // Create first rate
    $response = $this->post(route('rate.store'), [
        'rate' => '1.25',
        'currency_id' => $currency->id,
        'user_id' => 0,
    ]);

    $response->assertRedirect(route('rate.index'));
    
    // Verify first rate in DB
    $rate1 = Rate::first();
    expect($rate1)->not->toBeNull();
    expect($rate1->rate)->toBe('1.25');
    
    // Create second rate
    $this->post(route('rate.store'), [
        'rate' => '1.30',
        'currency_id' => $currency->id,
        'user_id' => 0,
    ]);
    
    // Deleting the first rate to test the deletion + count + 1 bug scenario
    $rate1->delete();
    
    // Create third rate
    $response = $this->post(route('rate.store'), [
        'rate' => '1.35',
        'currency_id' => $currency->id,
        'user_id' => 0,
    ]);
    
    $response->assertRedirect(route('rate.index'));

    // Check database has rates and does not crash with integrity violations
    $rates = Rate::all();
    expect($rates->count())->toBe(2);
});

it('findCommission static method works correctly without using static $this', function () {
    $currency = Currency::create([
        'code' => 'USD',
        'origin' => 'UK',
        'origin_symbol' => '£',
        'destination' => 'USA',
        'destination_symbol' => '$',
        'income_category' => 'commission',
        'status' => 1
    ]);

    Commission::create([
        'start_from' => '0',
        'end_at' => '100',
        'value' => '5',
        'agent_quota' => '50',
        'user_id' => 0,
        'currency_id' => $currency->id,
    ]);

    // Unauthenticated findCommission
    $res = Commission::findCommission(50);
    expect($res)->not->toBeNull();
    expect($res->value)->toBe('5');

    // Authenticated findCommission
    $user = User::factory()->create(['type' => 'customer']);
    $this->actingAs($user);

    // Should still work without throwing $this error
    $resAuthenticated = Commission::findCommission(50);
    expect($resAuthenticated)->toBeNull(); // Since there is no commission for this specific user_id in DB, but it should not crash!
});

it('returns rates sorted by created_at desc in rate.index', function () {
    $admin = User::factory()->create(['type' => 'admin']);
    $this->actingAs($admin);

    $currency = Currency::create([
        'code' => 'USD',
        'origin' => 'UK',
        'origin_symbol' => '£',
        'destination' => 'USA',
        'destination_symbol' => '$',
        'income_category' => 'commission',
        'status' => 1
    ]);

    $rateOld = Rate::create([
        'rate' => '1.10',
        'currency_id' => $currency->id,
        'user_id' => 0
    ]);
    $rateOld->created_at = now()->subDays(2);
    $rateOld->timestamps = false;
    $rateOld->save();

    $rateNew = Rate::create([
        'rate' => '1.20',
        'currency_id' => $currency->id,
        'user_id' => 0
    ]);
    $rateNew->created_at = now();
    $rateNew->timestamps = false;
    $rateNew->save();

    $response = $this->get(route('rate.index'));
    $response->assertStatus(200);

    $viewRates = $response->viewData('rates');
    expect($viewRates->first()->id)->toBe($rateNew->id);
    expect($viewRates->last()->id)->toBe($rateOld->id);
});

it('returns commissions sorted by created_at desc in commission.index', function () {
    $admin = User::factory()->create(['type' => 'admin']);
    $this->actingAs($admin);

    $currency = Currency::create([
        'code' => 'USD',
        'origin' => 'UK',
        'origin_symbol' => '£',
        'destination' => 'USA',
        'destination_symbol' => '$',
        'income_category' => 'commission',
        'status' => 1
    ]);

    $commissionOld = Commission::create([
        'start_from' => '0',
        'end_at' => '100',
        'value' => '5',
        'agent_quota' => '50',
        'user_id' => 0,
        'currency_id' => $currency->id
    ]);
    $commissionOld->created_at = now()->subDays(2);
    $commissionOld->timestamps = false;
    $commissionOld->save();

    $commissionNew = Commission::create([
        'start_from' => '0',
        'end_at' => '100',
        'value' => '10',
        'agent_quota' => '50',
        'user_id' => 0,
        'currency_id' => $currency->id
    ]);
    $commissionNew->created_at = now();
    $commissionNew->timestamps = false;
    $commissionNew->save();

    $response = $this->get(route('commission.index'));
    $response->assertStatus(200);

    $viewCommissions = $response->viewData('commissions');
    expect($viewCommissions->first()->id)->toBe($commissionNew->id);
    expect($viewCommissions->last()->id)->toBe($commissionOld->id);
});

it('returns user-specific rate via currency api if user_id is provided', function () {
    $currency = Currency::create([
        'code' => 'NGN',
        'origin' => 'UK',
        'origin_symbol' => '£',
        'destination' => 'Nigeria',
        'destination_symbol' => '₦',
        'income_category' => 'commission',
        'status' => 1
    ]);

    $agent = User::factory()->create(['type' => 'agent']);

    // Default rate for everyone
    $defaultRate = Rate::create([
        'rate' => '500.00',
        'bou_rate' => '480.00',
        'sold_rate' => '490.00',
        'currency_id' => $currency->id,
        'user_id' => 0
    ]);

    // Custom rate for the agent
    $customRate = Rate::create([
        'rate' => '550.00',
        'bou_rate' => '530.00',
        'sold_rate' => '540.00',
        'currency_id' => $currency->id,
        'user_id' => $agent->id
    ]);

    // Test without user_id - should return default rate
    $responseDefault = $this->get('/api/currency/' . $currency->id . '/rate');
    $responseDefault->assertStatus(200);
    expect($responseDefault->json('rate'))->toBe('500.00');

    // Test with user_id - should return custom rate
    $responseCustom = $this->get('/api/currency/' . $currency->id . '/rate?user_id=' . $agent->id);
    $responseCustom->assertStatus(200);
    expect($responseCustom->json('rate'))->toBe('550.00');
});
