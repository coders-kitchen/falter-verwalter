<?php

use App\Models\Family;
use App\Models\Genus;
use App\Models\Habitat;
use App\Models\Species;
use App\Models\Subfamily;
use App\Models\Tag;
use App\Models\User;

test('admin species detail page renders read-only species facts and navigation links', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $family = Family::create([
        'user_id' => $user->id,
        'name' => 'Nymphalidae',
        'type' => 'butterfly',
    ]);

    $subfamily = Subfamily::create([
        'family_id' => $family->id,
        'name' => 'Nymphalinae',
    ]);

    $genus = Genus::create([
        'subfamily_id' => $subfamily->id,
        'name' => 'Vanessa',
    ]);

    $habitat = Habitat::create([
        'user_id' => $user->id,
        'name' => 'Wiesen',
        'level' => 0,
    ]);

    $tag = Tag::create([
        'name' => 'Tagfalter',
        'slug' => 'tagfalter',
        'is_active' => true,
    ]);

    $species = Species::create([
        'user_id' => $user->id,
        'family_id' => $family->id,
        'genus_id' => $genus->id,
        'name' => 'Admiral',
        'scientific_name' => 'Vanessa atalanta',
        'size_category' => 'L',
        'hibernation_stage' => 'adult',
        'adult_phagy_level' => 'polyphag',
        'larval_phagy_level' => 'oligophag',
        'generations_per_year' => 2,
        'special_features' => 'Rote Baender',
    ]);

    $species->habitats()->attach($habitat->id);
    $species->tags()->attach($tag->id);

    $response = $this->get(route('admin.species.show', $species));

    $response->assertOk();
    $response->assertSee('Admiral');
    $response->assertSee('Vanessa atalanta');
    $response->assertSee('Nymphalidae');
    $response->assertSee('Nymphalinae');
    $response->assertSee('Vanessa');
    $response->assertSee('L');
    $response->assertSee('Imago');
    $response->assertSee('Polyphag');
    $response->assertSee('Oligophag');
    $response->assertSee('2');
    $response->assertSee('Rote Baender');
    $response->assertSee('Tagfalter');
    $response->assertSee('Wiesen');
    $response->assertSee('Pflanzen');
    $response->assertSee('Verbreitungsgebiete');
    $response->assertSee('Generationen');
    $response->assertSee(route('admin.speciesPlants.index', $species), false);
    $response->assertSee(route('admin.speciesDistributionAreas.index', $species), false);
    $response->assertSee(route('admin.generations.index', $species), false);
});

test('admin species detail page shows stable placeholders and empty states for missing optional values', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $family = Family::create([
        'user_id' => $user->id,
        'name' => 'Pieridae',
        'type' => 'butterfly',
    ]);

    $species = Species::create([
        'user_id' => $user->id,
        'family_id' => $family->id,
        'genus_id' => null,
        'name' => 'Kohlweissling',
        'scientific_name' => null,
        'size_category' => 'M',
        'hibernation_stage' => null,
        'adult_phagy_level' => null,
        'larval_phagy_level' => null,
        'generations_per_year' => null,
        'special_features' => null,
    ]);

    $response = $this->get(route('admin.species.show', $species));

    $response->assertOk();
    $response->assertSee('Kohlweissling');
    $response->assertSee('Pieridae');
    $response->assertSee('Keine Tags zugewiesen.');
    $response->assertSee('Keine Lebensräume zugewiesen.');
    $response->assertSee('Taxonomiepfad');
    $response->assertSee('Besondere Merkmale');
    $response->assertSee('—');
});
