<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Policies\UserPolicy;
use App\User;

uses(RefreshDatabase::class);
it('test admin can view all data', function () {
    $user = User::factory()->create(['type' => 'admin']);
    $this->actingAs($user);

    $userPolicy = new UserPolicy();

    $this->assertTrue($userPolicy->viewAllData($user));

});


it('tests customer can not view all data', function () {
    $user = User::factory()->create(['type' => 'customer']);
    $this->actingAs($user);

    $userPolicy = new UserPolicy();

    $this->assertFalse($userPolicy->viewAllData($user));
});