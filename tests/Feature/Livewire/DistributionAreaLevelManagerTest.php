<?php

use App\Livewire\DistributionAreaLevelManager;
use App\Models\DistributionArea;
use App\Models\DistributionAreaLevel;
use App\Models\User;
use Livewire\Livewire;

test('creating a level generates a unique code and appends the next sort order', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $expectedSortOrder = DistributionAreaLevel::query()->max('sort_order') + 1;

    Livewire::test(DistributionAreaLevelManager::class)
        ->call('openCreateModal')
        ->set('form.name', 'Region')
        ->set('form.description', 'Admin-defined detail level')
        ->call('save');

    $this->assertDatabaseHas('distribution_area_levels', [
        'name' => 'Region',
        'description' => 'Admin-defined detail level',
        'sort_order' => $expectedSortOrder,
        'code' => 'region',
    ]);
});

test('editing a level updates name and description without changing code', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $level = DistributionAreaLevel::create([
        'name' => 'Alt',
        'code' => 'stable-code',
        'description' => 'Vorher',
        'sort_order' => 10,
        'map_role' => 'detail',
    ]);

    Livewire::test(DistributionAreaLevelManager::class)
        ->call('openEditModal', $level->id)
        ->set('form.name', 'Neu')
        ->set('form.description', 'Nachher')
        ->call('save');

    $this->assertDatabaseHas('distribution_area_levels', [
        'id' => $level->id,
        'name' => 'Neu',
        'description' => 'Nachher',
        'code' => 'stable-code',
    ]);
});


test('move up swaps sort order with the previous level', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    DistributionAreaLevel::query()->delete();

    $first = DistributionAreaLevel::create(['name' => 'Land', 'code' => 'land', 'sort_order' => 10, 'map_role' => 'detail']);
    $second = DistributionAreaLevel::create(['name' => 'Region', 'code' => 'region', 'sort_order' => 20, 'map_role' => 'detail']);

    Livewire::test(DistributionAreaLevelManager::class)
        ->call('moveUp', $second->id);

    expect($first->fresh()->sort_order)->toBe(20);
    expect($second->fresh()->sort_order)->toBe(10);
});

test('move down swaps sort order with the next level', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    DistributionAreaLevel::query()->delete();

    $first = DistributionAreaLevel::create(['name' => 'Land', 'code' => 'land', 'sort_order' => 10, 'map_role' => 'detail']);
    $second = DistributionAreaLevel::create(['name' => 'Region', 'code' => 'region', 'sort_order' => 20, 'map_role' => 'detail']);

    Livewire::test(DistributionAreaLevelManager::class)
        ->call('moveDown', $first->id);

    expect($first->fresh()->sort_order)->toBe(20);
    expect($second->fresh()->sort_order)->toBe(10);
});

test('editing sort order normalizes the stored sequence', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    DistributionAreaLevel::query()->delete();

    $a = DistributionAreaLevel::create(['name' => 'A', 'code' => 'a', 'sort_order' => 10, 'map_role' => 'detail']);
    $b = DistributionAreaLevel::create(['name' => 'B', 'code' => 'b', 'sort_order' => 20, 'map_role' => 'detail']);
    $c = DistributionAreaLevel::create(['name' => 'C', 'code' => 'c', 'sort_order' => 30, 'map_role' => 'detail']);

    Livewire::test(DistributionAreaLevelManager::class)
        ->call('openEditModal', $c->id)
        ->set('form.sort_order', 1)
        ->call('save');

    expect(DistributionAreaLevel::orderBy('sort_order')->pluck('name')->all())
        ->toBe(['C', 'A', 'B']);
});

test('manager shows usage counts for levels with distribution areas', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    DistributionAreaLevel::query()->delete();

    $level = DistributionAreaLevel::create([
        'name' => 'Region',
        'code' => 'region',
        'sort_order' => 10,
        'map_role' => 'detail',
    ]);

    DistributionArea::create([
        'user_id' => $user->id,
        'distribution_area_level_id' => $level->id,
        'name' => 'Bergisches Land',
        'code' => 'bergisches-land',
    ]);

    Livewire::test(DistributionAreaLevelManager::class)
        ->assertSee('1');
});


test('manager shows level rows, usage count, and reorder actions', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    DistributionAreaLevel::query()->delete();

    DistributionAreaLevel::create([
        'name' => 'Region',
        'code' => 'region',
        'description' => 'Visible in admin list',
        'sort_order' => 10,
        'map_role' => 'detail',
    ]);

    Livewire::test(DistributionAreaLevelManager::class)
        ->assertSee('Region')
        ->assertSee('Visible in admin list')
        ->assertSee('Bearbeiten')
        ->assertSee('Nach oben')
        ->assertSee('Nach unten');
});
