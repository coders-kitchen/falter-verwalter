<?php

use App\Livewire\ImpressumManager;
use App\Models\LegalNotice;
use App\Models\User;
use Livewire\Livewire;

test('admin can create the legal notice singleton', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin);

    Livewire::test(ImpressumManager::class)
        ->set('form.publisher_name', 'Falter Verwalter e.V.')
        ->set('form.street_address', 'Musterweg 12')
        ->set('form.postal_code', '12345')
        ->set('form.city', 'Koeln')
        ->set('form.email', 'kontakt@example.test')
        ->set('form.phone', '+49 123 456789')
        ->set('form.supplementary_text', 'Vertreten durch den Vorstand.')
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('legal_notices', [
        'publisher_name' => 'Falter Verwalter e.V.',
        'street_address' => 'Musterweg 12',
        'postal_code' => '12345',
        'city' => 'Koeln',
        'email' => 'kontakt@example.test',
        'phone' => '+49 123 456789',
        'supplementary_text' => 'Vertreten durch den Vorstand.',
    ]);
});

test('admin updates the existing legal notice instead of creating a second record', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin);

    $legalNotice = LegalNotice::create([
        'publisher_name' => 'Alt',
        'street_address' => 'Altstrasse 1',
        'postal_code' => '11111',
        'city' => 'Bonn',
        'email' => 'alt@example.test',
    ]);

    Livewire::test(ImpressumManager::class)
        ->set('form.publisher_name', 'Neu')
        ->set('form.street_address', 'Neustrasse 2')
        ->set('form.postal_code', '22222')
        ->set('form.city', 'Koeln')
        ->set('form.email', 'neu@example.test')
        ->call('save')
        ->assertHasNoErrors();

    expect(LegalNotice::count())->toBe(1);

    $this->assertDatabaseHas('legal_notices', [
        'id' => $legalNotice->id,
        'publisher_name' => 'Neu',
        'street_address' => 'Neustrasse 2',
        'postal_code' => '22222',
        'city' => 'Koeln',
        'email' => 'neu@example.test',
    ]);
});

test('manager loads existing values into the form', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin);

    LegalNotice::create([
        'publisher_name' => 'Falter Verwalter e.V.',
        'street_address' => 'Musterweg 12',
        'postal_code' => '12345',
        'city' => 'Koeln',
        'email' => 'kontakt@example.test',
        'phone' => '+49 123 456789',
    ]);

    Livewire::test(ImpressumManager::class)
        ->assertSet('form.publisher_name', 'Falter Verwalter e.V.')
        ->assertSet('form.street_address', 'Musterweg 12')
        ->assertSet('form.postal_code', '12345')
        ->assertSet('form.city', 'Koeln')
        ->assertSet('form.email', 'kontakt@example.test')
        ->assertSet('form.phone', '+49 123 456789');
});

test('manager rejects missing required fields', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin);

    Livewire::test(ImpressumManager::class)
        ->set('form.publisher_name', '')
        ->set('form.street_address', '')
        ->set('form.postal_code', '')
        ->set('form.city', '')
        ->set('form.email', '')
        ->call('save')
        ->assertHasErrors([
            'form.publisher_name' => 'required',
            'form.street_address' => 'required',
            'form.postal_code' => 'required',
            'form.city' => 'required',
            'form.email' => 'required',
        ]);
});

test('manager rejects invalid email addresses', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin);

    Livewire::test(ImpressumManager::class)
        ->set('form.publisher_name', 'Falter Verwalter e.V.')
        ->set('form.street_address', 'Musterweg 12')
        ->set('form.postal_code', '12345')
        ->set('form.city', 'Koeln')
        ->set('form.email', 'ungueltig')
        ->call('save')
        ->assertHasErrors(['form.email' => 'email']);
});

test('invalid submissions do not overwrite the last valid legal notice', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin);

    $legalNotice = LegalNotice::create([
        'publisher_name' => 'Falter Verwalter e.V.',
        'street_address' => 'Musterweg 12',
        'postal_code' => '12345',
        'city' => 'Koeln',
        'email' => 'kontakt@example.test',
        'supplementary_text' => 'Gueltiger Stand',
    ]);

    Livewire::test(ImpressumManager::class)
        ->set('form.publisher_name', '')
        ->set('form.street_address', 'Neue Adresse 5')
        ->set('form.postal_code', '54321')
        ->set('form.city', 'Berlin')
        ->set('form.email', 'ungueltig')
        ->call('save')
        ->assertHasErrors([
            'form.publisher_name' => 'required',
            'form.email' => 'email',
        ]);

    $legalNotice->refresh();

    expect($legalNotice->publisher_name)->toBe('Falter Verwalter e.V.');
    expect($legalNotice->street_address)->toBe('Musterweg 12');
    expect($legalNotice->supplementary_text)->toBe('Gueltiger Stand');
});

test('non admin users are blocked from mounting the manager', function () {
    $viewer = User::factory()->create(['role' => 'viewer']);
    $this->actingAs($viewer);

    $this->get(route('admin.impressum.index'))->assertForbidden();
});
