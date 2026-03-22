# Butterfly Admin Species Detail Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Add a dedicated read-only admin species detail page that becomes the real breadcrumb parent for species subpages while preserving the current overview table and edit modal workflow.

**Architecture:** Extend the existing admin species flow with one new route and one new Livewire-backed detail page instead of redesigning the overview table. Keep `SpeciesManager` as the list page owner, extract species create/edit into a shared `SpeciesEditModal` component, make the species name link to the new detail page, and update the plants, distribution areas, and generations subpages so their breadcrumb species item links back to that page.

**Tech Stack:** Laravel, Livewire, Blade, Pest

---

## File Structure

### Create

- `app/Livewire/SpeciesDetail.php`
- `app/Livewire/SpeciesEditModal.php`
- `resources/views/admin/species-detail.blade.php`
- `resources/views/livewire/species-detail.blade.php`
- `resources/views/livewire/species-edit-modal.blade.php`
- `tests/Feature/SpeciesDetailPageTest.php`

### Modify

- `routes/web.php`
- `app/Livewire/SpeciesManager.php`
- `resources/views/livewire/species-manager.blade.php`
- `resources/views/livewire/species-plant-manager.blade.php`
- `resources/views/livewire/species-distribution-area-manager.blade.php`
- `resources/views/livewire/generation-manager.blade.php`

### Existing references

- `docs/superpowers/specs/2026-03-21-butterfly-admin-overview-design.md`
- `resources/views/admin/species.blade.php`
- `resources/views/admin/species-plants.blade.php`
- `resources/views/admin/species-distribution-areas.blade.php`
- `resources/views/admin/generations.blade.php`
- `app/Models/Species.php`
- `tests/Feature/Livewire/SpeciesPlantManagerTest.php`
- `tests/Feature/DashboardTest.php`

## Implementation Notes

- Use a new named route for the admin detail page: `admin.species.show`.
- Make the species name in the overview table the primary link to the new detail page.
- Keep the existing action buttons in the overview table unchanged so current workflows still work.
- The new detail page should render placeholders as `—` for missing scalar values.
- Empty tags and empty habitats should render a visible empty state, not disappear.
- Do not surface obsolete species attributes: `pupal_duration_days`, `red_list_status_de`, `red_list_status_eu`, `abundance_trend`, `protection_status`, or `gender_differences`.
- Editing from the detail page should reuse the existing species modal behavior rather than introducing a second editing implementation.
- Use a new shared Livewire component named `SpeciesEditModal` as the single owner of the species create/edit form state and modal markup. Both `SpeciesManager` and `SpeciesDetail` should trigger that shared component instead of maintaining separate form implementations.
- Use one shared event contract for modal opening: `open-species-edit-modal` with `speciesId: null` for create mode and `speciesId: <id>` for edit mode.

### Task 1: Add route-level tests for the new admin species detail page

**Files:**
- Create: `tests/Feature/SpeciesDetailPageTest.php`
- Reference: `routes/web.php`
- Reference: `app/Models/Species.php`

- [ ] **Step 1: Write the failing feature tests for the new detail route and page content**

```php
use App\Models\Family;
use App\Models\Genus;
use App\Models\Habitat;
use App\Models\Species;
use App\Models\Subfamily;
use App\Models\Tag;
use App\Models\User;

it('renders the admin species detail page with read-only species facts', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $family = Family::create(['user_id' => $user->id, 'name' => 'Nymphalidae', 'type' => 'butterfly']);
    $subfamily = Subfamily::create(['family_id' => $family->id, 'name' => 'Nymphalinae']);
    $genus = Genus::create(['subfamily_id' => $subfamily->id, 'name' => 'Vanessa']);
    $habitat = Habitat::create(['name' => 'Wiesen']);
    $tag = Tag::create(['name' => 'Tagfalter', 'slug' => 'tagfalter', 'is_active' => true]);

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
        'generations_per_year' => '2',
        'special_features' => 'Rote Baender',
    ]);

    $species->habitats()->attach($habitat->id);
    $species->tags()->attach($tag->id);

    $this->get(route('admin.species.show', $species))
        ->assertOk()
        ->assertSee('Admiral')
        ->assertSee('Vanessa atalanta')
        ->assertSee('Vanessa')
        ->assertSee('Nymphalidae')
        ->assertSee('Wiesen')
        ->assertSee('Tagfalter')
        ->assertSee('L')
        ->assertSee('adult')
        ->assertSee('polyphag')
        ->assertSee('oligophag')
        ->assertSee('2')
        ->assertSee('Rote Baender')
        ->assertSee('Bearbeiten')
        ->assertSee('Pflanzen')
        ->assertSee('Verbreitungsgebiete')
        ->assertSee('Generationen');
});

it('shows stable placeholders on the admin species detail page for missing optional values', function () {
    // create a species with minimal required data
    // assert `—` is rendered for missing genus, hibernation stage, adult phagy, larval phagy, and special features
    // assert the page shows a visible empty-state label for tags and habitats rather than blank space
});
```

- [ ] **Step 2: Run the new test file to verify it fails**

Run: `php artisan test tests/Feature/SpeciesDetailPageTest.php -v`
Expected: FAIL because `admin.species.show` and the detail page do not exist yet.

- [ ] **Step 3: Add the new admin detail route**

```php
Route::get('species/{species}', function (\App\Models\Species $species) {
    return view('admin.species-detail', ['species' => $species]);
})->name('admin.species.show');
```

Place this route inside the existing authenticated admin group near the other species routes so the route hierarchy stays discoverable.

- [ ] **Step 4: Run the route-level tests again to keep the failure focused on missing UI implementation**

Run: `php artisan test tests/Feature/SpeciesDetailPageTest.php --filter="admin species detail page" -v`
Expected: FAIL with missing view or missing rendered content assertions.

- [ ] **Step 5: Commit**

```bash
git add routes/web.php tests/Feature/SpeciesDetailPageTest.php
git commit -m "test: add admin species detail route coverage"
```

### Task 2: Implement the new Livewire-backed admin species detail page

**Files:**
- Create: `app/Livewire/SpeciesDetail.php`
- Create: `app/Livewire/SpeciesEditModal.php`
- Create: `resources/views/admin/species-detail.blade.php`
- Create: `resources/views/livewire/species-detail.blade.php`
- Create: `resources/views/livewire/species-edit-modal.blade.php`
- Modify: `app/Livewire/SpeciesManager.php`
- Modify: `resources/views/livewire/species-manager.blade.php`
- Modify: `tests/Feature/SpeciesDetailPageTest.php`

- [ ] **Step 1: Extend the failing tests with explicit assertions for placeholders, tags, habitats, and the action bar**

```php
it('shows an empty-state treatment for tags and habitats on the admin species detail page', function () {
    // create a species without tags or habitats
    // assert the page renders explicit empty-state text such as `Keine Tags zugewiesen` and `Keine Lebensraeume zugewiesen`
});

it('renders an edit trigger and route links from the admin species detail page', function () {
    // assert Bearbeiten button exists and the three action links point at the existing subpages
});

it('keeps the overview-page edit action working through the shared species modal after extraction', function () {
    // load the admin species index page
    // trigger Bearbeiten from the overview page
    // assert the shared modal opens with the species values prefilled
    // submit one changed field and assert the species record is updated
});
```

- [ ] **Step 2: Run the targeted test file to verify it still fails**

Run: `php artisan test tests/Feature/SpeciesDetailPageTest.php -v`
Expected: FAIL because the detail component and view do not exist yet.

- [ ] **Step 3: Create the new detail component and Blade views with minimal passing behavior**

```php
namespace App\Livewire;

use App\Models\Species;
use Livewire\Component;

class SpeciesDetail extends Component
{
    public Species $species;
    public function mount(Species $species): void
    {
        $this->species = $species->load(['genus.subfamily.family', 'family', 'tags', 'habitats']);
    }

    public function openEditModal(): void
    {
        $this->dispatch('open-species-edit-modal', speciesId: $this->species->id);
    }

    public function render()
    {
        return view('livewire.species-detail');
    }
}
```

```blade
{{-- resources/views/admin/species-detail.blade.php --}}
@extends('layouts.app')

@section('title', $species->name)

@section('content')
    @livewire('species-detail', ['species' => $species], key('species-detail-'.$species->id))
@endsection
```

```blade
{{-- resources/views/livewire/species-detail.blade.php --}}
<div class="space-y-6">
    <div class="text-sm breadcrumbs">
        <ul>
            <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('admin.species.index') }}">Arten</a></li>
            <li>{{ $species->name }}</li>
        </ul>
    </div>

    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div>
            <h1 class="text-3xl font-bold">{{ $species->name }}</h1>
            <p class="text-base-content/70">{{ $species->scientific_name ?: '—' }}</p>
        </div>

        <div class="flex flex-wrap gap-2">
            <button type="button" wire:click="openEditModal" class="btn btn-info">Bearbeiten</button>
            <a href="{{ route('admin.speciesPlants.index', $species) }}" class="btn btn-success">Pflanzen</a>
            <a href="{{ route('admin.speciesDistributionAreas.index', $species) }}" class="btn btn-success">Verbreitungsgebiete</a>
            <a href="{{ route('admin.generations.index', $species) }}" class="btn btn-success">Generationen</a>
        </div>
    </div>

    {{-- render the approved read-only facts with `—` placeholders and explicit empty states for tags/habitats --}}

    <livewire:species-edit-modal />
</div>
```

Use one small helper method or inline expression style consistently for placeholders, but do not introduce an app-wide formatting abstraction for this feature.

- [ ] **Step 4: Extract the edit form into a shared `SpeciesEditModal` Livewire component and wire both screens to it**

Implement this concrete reuse path:

- move the species edit form state, validation, save logic, and modal markup out of `SpeciesManager` into `app/Livewire/SpeciesEditModal.php` and `resources/views/livewire/species-edit-modal.blade.php`
- render `<livewire:species-edit-modal />` in both the overview page and the new detail page
- have `SpeciesManager` dispatch `open-species-edit-modal` with `speciesId: null` for `+ Neue Art` and with `speciesId: <id>` for edits instead of owning the form directly
- have `SpeciesDetail` dispatch the same `open-species-edit-modal` event with the current species id for `Bearbeiten`

This keeps one canonical edit implementation and gives the detail page a concrete, buildable path to the existing modal behavior.

- [ ] **Step 5: Run the detail-page tests to verify they pass**

Run: `php artisan test tests/Feature/SpeciesDetailPageTest.php -v`
Expected: PASS, including the empty-state placeholder checks and the overview-page shared-modal regression.

- [ ] **Step 6: Commit**

```bash
git add app/Livewire/SpeciesDetail.php app/Livewire/SpeciesEditModal.php app/Livewire/SpeciesManager.php resources/views/admin/species-detail.blade.php resources/views/livewire/species-detail.blade.php resources/views/livewire/species-edit-modal.blade.php resources/views/livewire/species-manager.blade.php tests/Feature/SpeciesDetailPageTest.php
git commit -m "feat: add admin species detail page"
```

### Task 3: Link the overview table into the new detail page without breaking existing actions

**Files:**
- Modify: `resources/views/livewire/species-manager.blade.php`
- Modify: `tests/Feature/SpeciesDetailPageTest.php`
- Reference: `app/Livewire/SpeciesManager.php`

- [ ] **Step 1: Add a failing navigation test that the overview table exposes the species detail link while keeping existing action buttons**

```php
it('links the species name from the admin overview table to the detail page without removing existing action routes', function () {
    // request the species index page
    // assert the species name links to admin.species.show
    // assert Pflanzen / Verbreitungsgebiete / Generationen actions still exist
});
```

- [ ] **Step 2: Run the targeted test to verify it fails**

Run: `php artisan test tests/Feature/SpeciesDetailPageTest.php --filter="overview table" -v`
Expected: FAIL because the species name is not yet linked to the new detail route.

- [ ] **Step 3: Update the species overview table to link the name cell to the new detail page**

```blade
<td>
    <a href="{{ route('admin.species.show', $item) }}" class="link link-hover font-semibold">
        {{ $item->name }}
    </a>
</td>
```

Keep the existing edit, plants, distribution areas, generations, and delete actions in place. This task is required to satisfy the new navigation contract from the spec: the overview table must gain the detail-page entry point without being redesigned.

- [ ] **Step 4: Run the targeted overview-link test to verify it passes**

Run: `php artisan test tests/Feature/SpeciesDetailPageTest.php --filter="overview table" -v`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add resources/views/livewire/species-manager.blade.php tests/Feature/SpeciesDetailPageTest.php
git commit -m "feat: link species overview rows to detail page"
```

### Task 4: Update species subpage breadcrumbs to use the real detail page

**Files:**
- Modify: `resources/views/livewire/species-plant-manager.blade.php`
- Modify: `resources/views/livewire/species-distribution-area-manager.blade.php`
- Modify: `resources/views/livewire/generation-manager.blade.php`
- Modify: `tests/Feature/SpeciesDetailPageTest.php`
- Reference: `tests/Feature/Livewire/SpeciesPlantManagerTest.php`

- [ ] **Step 1: Add failing navigation assertions for breadcrumb links on each species subpage**

```php
it('links the species breadcrumb back to the admin species detail page on the plants subpage', function () {
    // assert the breadcrumb contains a link to admin.species.show
});

it('links the species breadcrumb back to the admin species detail page on the distribution areas subpage', function () {
    // assert the breadcrumb contains a link to admin.species.show
});

it('links the species breadcrumb back to the admin species detail page on the generations subpage', function () {
    // assert the breadcrumb contains a link to admin.species.show
});
```

- [ ] **Step 2: Run the breadcrumb-focused tests to verify they fail**

Run: `php artisan test tests/Feature/SpeciesDetailPageTest.php --filter="breadcrumb" -v`
Expected: FAIL because the species breadcrumb item is currently plain text.

- [ ] **Step 3: Replace the plain-text species breadcrumb item with a link in each subpage view**

```blade
<li><a href="{{ route('admin.species.show', $species) }}">{{ $species->name }}</a></li>
```

Apply the same pattern to all three species subpages. This task is required to satisfy the breadcrumb-link requirement from the spec.

Apply the same pattern to:

- `resources/views/livewire/species-plant-manager.blade.php`
- `resources/views/livewire/species-distribution-area-manager.blade.php`
- `resources/views/livewire/generation-manager.blade.php`

- [ ] **Step 4: Run the new breadcrumb tests plus the existing species-plant regression suite**

Run: `php artisan test tests/Feature/SpeciesDetailPageTest.php --filter="breadcrumb" tests/Feature/Livewire/SpeciesPlantManagerTest.php -v`
Expected: PASS. This is the explicit breadcrumb-link regression check required by the spec.

- [ ] **Step 5: Commit**

```bash
git add resources/views/livewire/species-plant-manager.blade.php resources/views/livewire/species-distribution-area-manager.blade.php resources/views/livewire/generation-manager.blade.php tests/Feature/SpeciesDetailPageTest.php
git commit -m "feat: link species subpage breadcrumbs to detail page"
```

## Final Verification Checklist

- [ ] `php artisan test tests/Feature/SpeciesDetailPageTest.php -v`
- [ ] `php artisan test tests/Feature/Livewire/SpeciesPlantManagerTest.php tests/Feature/SpeciesDetailPageTest.php tests/Feature/DashboardTest.php -v`
- [ ] Confirm the `SpeciesDetailPageTest` suite explicitly covers the overview-table link regression and the three breadcrumb-link regressions
- [ ] Manually verify on `/admin/species` that the species name links to the new detail page while the existing action buttons still work
- [ ] Manually verify on `/admin/species/{species}` that placeholders, empty states, and the top action bar render correctly
- [ ] Manually verify the species breadcrumb on plants, distribution areas, and generations subpages navigates back to the new detail page
- [ ] Manually verify `Bearbeiten` on the detail page opens the same species edit flow rather than a duplicated implementation
