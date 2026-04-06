<?php

use App\Livewire\ImpressumManager;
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

test('guests are redirected from the impressum admin page to login', function () {
    $response = $this->get(route('admin.impressum.index'));

    $response->assertRedirect(route('login'));
});

test('admins can open the impressum admin page', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin);

    $response = $this->get(route('admin.impressum.index'));

    $response->assertOk();
    $response->assertSeeLivewire(ImpressumManager::class);
});

test('non admin users cannot open the impressum admin page', function () {
    $viewer = User::factory()->create(['role' => 'viewer']);
    $this->actingAs($viewer);

    $response = $this->get(route('admin.impressum.index'));

    $response->assertForbidden();
});
