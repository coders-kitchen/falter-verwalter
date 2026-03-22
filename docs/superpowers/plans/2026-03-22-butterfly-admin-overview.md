# Butterfly Admin Overview Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Add a hybrid butterfly admin overview so species rows are informative at a glance and can expand inline to show richer read-only detail plus quick actions.

**Architecture:** Extend the existing `SpeciesManager` instead of creating a new admin screen. Keep the current edit modal for inline editing access, move the other common actions into an expandable detail panel, and split the Blade rendering into focused partials so the species manager view remains understandable.

**Tech Stack:** Laravel, Livewire, Blade, Pest

---

## File Structure

### Create

- `tests/Feature/Livewire/SpeciesManagerOverviewTest.php`
- `resources/views/livewire/species-manager/summary-row.blade.php`
- `resources/views/livewire/species-manager/detail-panel.blade.php`

### Modify

- `app/Livewire/SpeciesManager.php`
- `resources/views/livewire/species-manager.blade.php`

### Existing references

- `resources/views/admin/species.blade.php`
- `tests/Feature/DashboardTest.php`
- `tests/Feature/Livewire/SpeciesPlantManagerTest.php`
- `tests/Feature/Livewire/DistributionAreaManagerTest.php`
- `app/Models/Species.php`
- `app/Models/SpeciesPlant.php`
- `docs/superpowers/specs/2026-03-21-butterfly-admin-overview-design.md`

## Implementation Notes

- Preserve the existing species admin page and edit modal.
- In iteration 1, only `Edit` opens inline; `Plants`, `Distribution Areas`, and `Generations` remain dedicated flows but should move into the expanded detail panel.
- Keep only one expanded row open at a time.
- Use capped tag previews in the collapsed row.
- Prefer loading the summary data eagerly in the main query; only introduce on-demand detail loading if the expanded payload becomes too heavy during implementation.
- Because `resources/views/livewire/species-manager.blade.php` is already large, move the new row/detail markup into partials rather than expanding that file further.

### Task 1: Add failing overview tests for collapsed rows and expansion state

**Files:**
- Create: `tests/Feature/Livewire/SpeciesManagerOverviewTest.php`
- Reference: `app/Livewire/SpeciesManager.php`
- Reference: `resources/views/livewire/species-manager.blade.php`

- [ ] **Step 1: Write the failing Livewire tests for summary rows and expansion**

```php
use App\Livewire\SpeciesManager;
use App\Models\Family;
use App\Models\Genus;
use App\Models\Species;
use App\Models\Subfamily;
use App\Models\Tag;
use App\Models\ThreatCategory;
use App\Models\User;
use Livewire\Livewire;

test('species manager shows collapsed butterfly summaries with genus, threat, counts, and tag preview', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $family = Family::create(['user_id' => $user->id, 'name' => 'Nymphalidae', 'type' => 'butterfly']);
    $subfamily = Subfamily::create(['family_id' => $family->id, 'name' => 'Nymphalinae']);
    $genus = Genus::create(['subfamily_id' => $subfamily->id, 'name' => 'Vanessa']);
    $threat = ThreatCategory::create([
        'user_id' => $user->id,
        'code' => 'LC',
        'label' => 'Nicht gefaehrdet',
        'description' => 'Nicht gefaehrdet',
        'rank' => 1,
        'color_code' => '#00aa00',
    ]);

    $species = Species::create([
        'user_id' => $user->id,
        'family_id' => $family->id,
        'genus_id' => $genus->id,
        'name' => 'Distelfalter',
        'scientific_name' => 'Vanessa cardui',
        'size_category' => 'M',
    ]);

    $species->tags()->attach(Tag::create(['name' => 'Wanderfalter', 'slug' => 'wanderfalter', 'is_active' => true])->id);

    Livewire::test(SpeciesManager::class)
        ->assertSee('Distelfalter')
        ->assertSee('Vanessa cardui')
        ->assertSee('Vanessa')
        ->assertSee('Wanderfalter');
});

test('species manager allows only one expanded row at a time', function () {
    // create two species and verify toggling the second collapses the first
});
```

- [ ] **Step 2: Run the new test file to verify it fails**

Run: `php artisan test tests/Feature/Livewire/SpeciesManagerOverviewTest.php -v`
Expected: FAIL because the current species manager does not render the new summary fields or expansion state.

- [ ] **Step 3: Add minimal component state for overview expansion**

```php
public ?int $expandedSpeciesId = null;

public function toggleExpandedSpecies(int $speciesId): void
{
    $this->expandedSpeciesId = $this->expandedSpeciesId === $speciesId
        ? null
        : $speciesId;
}
```

Also extend the main query to preload the summary data needed for the collapsed row:

- `genus`
- `tags`
- `threatCategory` if available in the current model
- counts for plants, distribution areas, and generations

- [ ] **Step 4: Run the overview tests to verify the first red-to-green cycle passes**

Run: `php artisan test tests/Feature/Livewire/SpeciesManagerOverviewTest.php --filter="collapsed butterfly summaries|one expanded row" -v`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add app/Livewire/SpeciesManager.php tests/Feature/Livewire/SpeciesManagerOverviewTest.php
git commit -m "feat: add species overview state"
```

### Task 2: Render the compact hybrid row summary in focused Blade partials

**Files:**
- Create: `resources/views/livewire/species-manager/summary-row.blade.php`
- Modify: `resources/views/livewire/species-manager.blade.php`
- Modify: `tests/Feature/Livewire/SpeciesManagerOverviewTest.php`

- [ ] **Step 1: Write the failing render assertions for the compact row layout**

```php
test('species manager renders compact rows with summary badges and tag overflow handling', function () {
    // create a species with multiple tags
    // assert genus, threat, count badges, and visible tag preview are rendered
});
```

- [ ] **Step 2: Run the targeted test to verify it fails**

Run: `php artisan test tests/Feature/Livewire/SpeciesManagerOverviewTest.php --filter="compact rows" -v`
Expected: FAIL because the current Blade view is still the old table-only layout.

- [ ] **Step 3: Implement the summary-row partial and integrate it into the species manager view**

```blade
{{-- resources/views/livewire/species-manager/summary-row.blade.php --}}
<tr class="hover">
    <td>
        <button type="button" wire:click="toggleExpandedSpecies({{ $item->id }})" class="w-full text-left">
            <div class="font-semibold">{{ $item->name }}</div>
            <div class="text-sm opacity-70">{{ $item->scientific_name ?: '—' }}</div>
        </button>
    </td>
    <td>{{ $item->genus?->name ?? '—' }}</td>
    <td>{{ $item->threatCategory?->label ?? '—' }}</td>
    <td>{{ $item->plants_count }}</td>
    <td>{{ $item->distribution_areas_count }}</td>
    <td>{{ $item->generations_count }}</td>
    <td>
        {{-- capped tag preview + overflow badge --}}
    </td>
</tr>
```

Integration rules:

- keep the list readable on desktop first, but do not break mobile layout
- use an explicit expand/collapse trigger in the row
- cap visible tags to a small preview count, then show a `+N` overflow badge

- [ ] **Step 4: Run the summary-row tests to verify they pass**

Run: `php artisan test tests/Feature/Livewire/SpeciesManagerOverviewTest.php --filter="compact rows|tag overflow" -v`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add resources/views/livewire/species-manager.blade.php resources/views/livewire/species-manager/summary-row.blade.php tests/Feature/Livewire/SpeciesManagerOverviewTest.php
git commit -m "feat: add butterfly summary rows"
```

### Task 3: Add the expanded read-only detail panel and quick actions

**Files:**
- Create: `resources/views/livewire/species-manager/detail-panel.blade.php`
- Modify: `app/Livewire/SpeciesManager.php`
- Modify: `resources/views/livewire/species-manager.blade.php`
- Modify: `tests/Feature/Livewire/SpeciesManagerOverviewTest.php`

- [ ] **Step 1: Write the failing test for expanded details and quick actions**

```php
test('expanded species panel shows richer read-only information and quick actions', function () {
    // create one species with related counts and tags
    // expand it
    // assert detail panel content plus Edit / Pflanzen / Verbreitungsgebiete / Generationen actions
});
```

- [ ] **Step 2: Run the targeted test to verify it fails**

Run: `php artisan test tests/Feature/Livewire/SpeciesManagerOverviewTest.php --filter="expanded species panel" -v`
Expected: FAIL because the expanded detail panel does not exist yet.

- [ ] **Step 3: Implement the detail-panel partial and wire quick actions**

```blade
{{-- resources/views/livewire/species-manager/detail-panel.blade.php --}}
<tr>
    <td colspan="7" class="bg-base-200/40">
        <div class="p-4 space-y-4">
            <div>
                <h3 class="font-semibold">{{ $item->name }}</h3>
                <p class="text-sm opacity-70">{{ $item->scientific_name ?: '—' }}</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>Gattung: {{ $item->genus?->name ?? '—' }}</div>
                <div>Gefaehrdung: {{ $item->threatCategory?->label ?? '—' }}</div>
                <div>Tags: ...</div>
                <div>Pflanzen: {{ $item->plants_count }}</div>
                <div>Verbreitungsgebiete: {{ $item->distribution_areas_count }}</div>
                <div>Generationen: {{ $item->generations_count }}</div>
            </div>

            <div class="flex gap-2 flex-wrap">
                <button wire:click="openEditModal({{ $item->id }})" class="btn btn-sm btn-info">Bearbeiten</button>
                <a href="{{ route('admin.speciesPlants.index', $item->id) }}" class="btn btn-sm btn-success">Pflanzen</a>
                <a href="{{ route('admin.speciesDistributionAreas.index', $item->id) }}" class="btn btn-sm btn-success">Verbreitungsgebiete</a>
                <a href="{{ route('admin.generations.index', $item->id) }}" class="btn btn-sm btn-success">Generationen</a>
            </div>
        </div>
    </td>
</tr>
```

Clarification to preserve from the spec:

- `Edit` remains inline by reopening the existing modal
- `Plants`, `Distribution Areas`, and `Generations` remain their existing dedicated flows, now surfaced from the expanded panel
- no inline editing is introduced in the detail panel

- [ ] **Step 4: Run the detail-panel test to verify it passes**

Run: `php artisan test tests/Feature/Livewire/SpeciesManagerOverviewTest.php --filter="expanded species panel" -v`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add app/Livewire/SpeciesManager.php resources/views/livewire/species-manager.blade.php resources/views/livewire/species-manager/detail-panel.blade.php tests/Feature/Livewire/SpeciesManagerOverviewTest.php
git commit -m "feat: add butterfly detail panel quick actions"
```

### Task 4: Regression coverage and final polish

**Files:**
- Modify: `tests/Feature/Livewire/SpeciesManagerOverviewTest.php`
- Modify: `app/Livewire/SpeciesManager.php`
- Modify: `resources/views/livewire/species-manager.blade.php`

- [ ] **Step 1: Write the failing test for empty-state placeholders and preserved modal editing access**

```php
test('species overview shows stable placeholders for empty relationships and can still open edit modal', function () {
    // create species with minimal related data
    // assert placeholders render
    // trigger edit action from expanded panel
    // assert modal opens
});
```

- [ ] **Step 2: Run the targeted test to verify it fails**

Run: `php artisan test tests/Feature/Livewire/SpeciesManagerOverviewTest.php --filter="stable placeholders|open edit modal" -v`
Expected: FAIL until placeholders and modal access are fully wired through the new layout.

- [ ] **Step 3: Implement the minimal polish needed for green**

Focus only on:

- placeholder rendering for missing threat/tags/relationship data
- preserving the existing edit-modal behavior from the expanded panel
- keeping the final view accessible and visually stable with only one expanded row at a time

- [ ] **Step 4: Run the full new overview test file**

Run: `php artisan test tests/Feature/Livewire/SpeciesManagerOverviewTest.php -v`
Expected: PASS.

- [ ] **Step 5: Run a focused regression set**

Run: `php artisan test tests/Feature/DashboardTest.php tests/Feature/Livewire/SpeciesManagerOverviewTest.php tests/Feature/Livewire/SpeciesPlantManagerTest.php tests/Feature/Livewire/DistributionAreaManagerTest.php -v`
Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add app/Livewire/SpeciesManager.php resources/views/livewire/species-manager.blade.php tests/Feature/Livewire/SpeciesManagerOverviewTest.php
git commit -m "feat: add butterfly admin overview"
```

## Final Verification Checklist

- [ ] `php artisan test tests/Feature/Livewire/SpeciesManagerOverviewTest.php -v`
- [ ] `php artisan test tests/Feature/DashboardTest.php tests/Feature/Livewire/SpeciesManagerOverviewTest.php tests/Feature/Livewire/SpeciesPlantManagerTest.php tests/Feature/Livewire/DistributionAreaManagerTest.php -v`
- [ ] Manually verify on `/admin/species` that rows stay scannable when collapsed
- [ ] Manually verify only one row expands at a time
- [ ] Manually verify `Bearbeiten` still opens the existing modal from the expanded panel
- [ ] Manually verify `Pflanzen`, `Verbreitungsgebiete`, and `Generationen` still reach the correct existing flows
