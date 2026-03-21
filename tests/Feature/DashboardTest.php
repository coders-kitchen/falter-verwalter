<?php

use App\Livewire\DistributionAreaLevelManager;
use App\Models\User;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('admin.dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('admin.dashboard'));
    $response->assertStatus(200);
});


test('authenticated users can open the distribution area levels admin page', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('admin.distribution-area-levels.index'));

    $response->assertOk();
    $response->assertSeeLivewire(DistributionAreaLevelManager::class);
});
