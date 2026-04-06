<?php

use App\Models\LegalNotice;

test('public impressum page renders fallback state when no legal notice exists', function () {
    $response = $this->get(route('impressum.index'));

    $response->assertOk();
    $response->assertSee('Impressum');
    $response->assertSee('Das Impressum wird derzeit vorbereitet');
});

test('public impressum page renders configured legal notice fields', function () {
    LegalNotice::create([
        'publisher_name' => 'Falter Verwalter e.V.',
        'street_address' => 'Musterweg 12',
        'postal_code' => '12345',
        'city' => 'Koeln',
        'email' => 'kontakt@example.test',
        'phone' => '+49 123 456789',
        'supplementary_text' => 'Vertreten durch den Vorstand.',
    ]);

    $response = $this->get(route('impressum.index'));

    $response->assertOk();
    $response->assertSee('Falter Verwalter e.V.');
    $response->assertSee('Musterweg 12');
    $response->assertSee('12345 Koeln');
    $response->assertSee('kontakt@example.test');
    $response->assertSee('+49 123 456789');
    $response->assertSee('Vertreten durch den Vorstand.');
});

test('public impressum page hides optional fields when they are empty', function () {
    LegalNotice::create([
        'publisher_name' => 'Falter Verwalter e.V.',
        'street_address' => 'Musterweg 12',
        'postal_code' => '12345',
        'city' => 'Koeln',
        'email' => 'kontakt@example.test',
    ]);

    $response = $this->get(route('impressum.index'));

    $response->assertOk();
    $response->assertDontSee('Weitere Angaben');
    $response->assertDontSee('Telefon');
});

test('public layout footer links to the impressum page', function () {
    $response = $this->get(route('changelog.index'));

    $response->assertOk();
    $response->assertSee(route('impressum.index'));
});
