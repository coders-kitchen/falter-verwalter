# Distribution Area Level Administration Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Add a dedicated admin screen for creating, renaming, describing, and reordering distribution area layers without editing seed data manually.

**Architecture:** Add a new authenticated admin route and page shell that mounts a dedicated `DistributionAreaLevelManager` Livewire component. Keep layer-definition concerns separate from `DistributionAreaManager`, with server-side ordering logic, system-managed `code` generation, and Livewire feature tests covering the user-facing behaviors.

**Tech Stack:** Laravel, Livewire, Blade, Pest

---

## File Structure

### Create

- `app/Livewire/DistributionAreaLevelManager.php`
- `resources/views/livewire/distribution-area-level-manager.blade.php`
- `resources/views/admin/distribution-area-levels.blade.php`
- `tests/Feature/Livewire/DistributionAreaLevelManagerTest.php`

### Modify

- `routes/web.php`
- `resources/views/layouts/app.blade.php`

### Existing references

- `app/Livewire/DistributionAreaManager.php`
- `resources/views/livewire/distribution-area-manager.blade.php`
- `tests/Feature/Livewire/DistributionAreaManagerTest.php`
- `app/Models/DistributionAreaLevel.php`
- `docs/superpowers/specs/2026-03-21-distribution-area-level-admin-design.md`

## Implementation Notes

- Follow the existing manager pattern used by `HabitatManager` and `DistributionAreaManager`.
- Keep `map_role` out of the UI for this first version.
- Keep `code` stable after creation; only derive it when creating a new layer.
- Prefer explicit `moveUp` / `moveDown` actions over drag-and-drop.
- Normalize persisted sort order after create and after direct sort-order edits.

### Task 1: Add admin entry point and navigation

**Files:**
- Modify: `routes/web.php`
- Modify: `resources/views/layouts/app.blade.php`
- Create: `resources/views/admin/distribution-area-levels.blade.php`
- Test: `tests/Feature/DashboardTest.php`

- [ ] **Step 1: Write the failing route/page test**

```php
use App\Models\User;

test('authenticated users can open the distribution area levels admin page', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('admin.distribution-area-levels.index'));

    $response->assertOk();
    $response->assertSeeLivewire('DistributionAreaLevelManager');
});
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/DashboardTest.php --filter=distribution_area_levels`
Expected: FAIL because the route/view/component do not exist yet.

- [ ] **Step 3: Add the route and page shell**

```php
// routes/web.php
Route::get('distribution-area-levels', function () {
    return view('admin.distribution-area-levels');
})->name('distribution-area-levels.index');
```

```blade
{{-- resources/views/admin/distribution-area-levels.blade.php --}}
@extends('layouts.app')

@section('title', 'Verbreitungsgebiet-Ebenen')

@section('content')
    @livewire('DistributionAreaLevelManager')
@endsection
```

- [ ] **Step 4: Add sidebar navigation**

```blade
<a href="{{ route('admin.distribution-area-levels.index') }}"
   @class(['active' => request()->routeIs('admin.distribution-area-levels.*'), 'block py-1 px-3 rounded hover:bg-base-300 transition-colors'])>
    <span class="sidebar-link-text transition-opacity duration-300" style="opacity: 1;">Gebiets-Ebenen verwalten</span>
</a>
```

Place this beside the existing `Verbreitungsgebiete verwalten` link in `resources/views/layouts/app.blade.php`.

- [ ] **Step 5: Run the route/page test to verify it passes**

Run: `php artisan test tests/Feature/DashboardTest.php --filter=distribution_area_levels`
Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add routes/web.php resources/views/layouts/app.blade.php resources/views/admin/distribution-area-levels.blade.php tests/Feature/DashboardTest.php
git commit -m "feat: add distribution area level admin page"
```

### Task 2: Add create and edit behavior in the Livewire manager

**Files:**
- Create: `app/Livewire/DistributionAreaLevelManager.php`
- Create: `tests/Feature/Livewire/DistributionAreaLevelManagerTest.php`
- Reference: `app/Models/DistributionAreaLevel.php`

- [ ] **Step 1: Write the failing Livewire tests for create and edit**

```php
use App\Livewire\DistributionAreaLevelManager;
use App\Models\DistributionAreaLevel;
use App\Models\User;
use Livewire\Livewire;

test('creating a level generates a unique code and appends the next sort order', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    DistributionAreaLevel::create([
        'name' => 'Bundesland',
        'code' => 'bundesland',
        'sort_order' => 10,
        'map_role' => 'detail',
    ]);

    Livewire::test(DistributionAreaLevelManager::class)
        ->call('openCreateModal')
        ->set('form.name', 'Region')
        ->set('form.description', 'Admin-defined detail level')
        ->call('save');

    $this->assertDatabaseHas('distribution_area_levels', [
        'name' => 'Region',
        'description' => 'Admin-defined detail level',
        'sort_order' => 11,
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
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/Livewire/DistributionAreaLevelManagerTest.php --filter=create`
Expected: FAIL because `DistributionAreaLevelManager` does not exist.

- [ ] **Step 3: Implement the minimal Livewire component state and save flow**

```php
class DistributionAreaLevelManager extends Component
{
    public $showModal = false;
    public ?DistributionAreaLevel $level = null;
    public array $form = [
        'name' => '',
        'description' => '',
        'sort_order' => 0,
    ];

    protected function rules(): array
    {
        return [
            'form.name' => 'required|string|max:255',
            'form.description' => 'nullable|string',
            'form.sort_order' => 'required|integer|min:1',
        ];
    }

    public function openCreateModal(): void { /* reset form with next sort order */ }
    public function openEditModal(DistributionAreaLevel $level): void { /* preload form */ }
    public function save(): void { /* validate, create/update, preserve code on edit */ }
}
```

Implementation details to include:

- create query ordered by `sort_order`, then `name`
- `withCount('distributionAreas')` on render
- helper to compute the next default sort order from the current max
- helper to generate unique slug codes on create only
- preserve `map_role` as the existing value on edit, default to `detail` on create unless the repo already exposes a stronger default rule

- [ ] **Step 4: Run the create/edit tests to verify they pass**

Run: `php artisan test tests/Feature/Livewire/DistributionAreaLevelManagerTest.php --filter="create|edit"`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add app/Livewire/DistributionAreaLevelManager.php tests/Feature/Livewire/DistributionAreaLevelManagerTest.php
git commit -m "feat: add distribution area level manager save flow"
```

### Task 3: Add ordering logic and usage visibility

**Files:**
- Modify: `app/Livewire/DistributionAreaLevelManager.php`
- Modify: `tests/Feature/Livewire/DistributionAreaLevelManagerTest.php`
- Reference: `app/Models/DistributionArea.php`

- [ ] **Step 1: Write the failing Livewire tests for move up, move down, normalization, and usage counts**

```php
test('move up swaps sort order with the previous level', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $first = DistributionAreaLevel::create(['name' => 'Land', 'code' => 'land', 'sort_order' => 10, 'map_role' => 'detail']);
    $second = DistributionAreaLevel::create(['name' => 'Region', 'code' => 'region', 'sort_order' => 20, 'map_role' => 'detail']);

    Livewire::test(DistributionAreaLevelManager::class)
        ->call('moveUp', $second->id);

    expect($first->fresh()->sort_order)->toBe(20);
    expect($second->fresh()->sort_order)->toBe(10);
});

test('editing sort order normalizes the stored sequence', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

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
```

Also add one assertion that render output shows the `distribution_areas_count` badge for a used level.

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/Livewire/DistributionAreaLevelManagerTest.php --filter="move|normalizes|usage"`
Expected: FAIL because the ordering methods and count rendering are missing.

- [ ] **Step 3: Implement ordering helpers and actions**

```php
public function moveUp(int $levelId): void
{
    // load ordered levels, find previous neighbor, swap sort_order values
}

public function moveDown(int $levelId): void
{
    // load ordered levels, find next neighbor, swap sort_order values
}

private function normalizeSortOrder(?int $priorityId = null, ?int $targetPosition = null): void
{
    // rebuild the ordered list and rewrite sort_order sequentially
}
```

Implementation rules:

- boundary rows no-op safely
- move actions swap with immediate neighbor only
- direct sort-order edits feed into the normalization helper after save
- keep the final sort-order sequence deterministic

- [ ] **Step 4: Run the ordering tests to verify they pass**

Run: `php artisan test tests/Feature/Livewire/DistributionAreaLevelManagerTest.php --filter="move|normalizes|usage"`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add app/Livewire/DistributionAreaLevelManager.php tests/Feature/Livewire/DistributionAreaLevelManagerTest.php
git commit -m "feat: add distribution area level ordering"
```

### Task 4: Build the Blade UI for listing, editing, and reordering

**Files:**
- Create: `resources/views/livewire/distribution-area-level-manager.blade.php`
- Modify: `tests/Feature/Livewire/DistributionAreaLevelManagerTest.php`
- Reference: `resources/views/livewire/habitat-manager.blade.php`
- Reference: `resources/views/livewire/distribution-area-manager.blade.php`

- [ ] **Step 1: Write the failing render/UI assertions**

```php
test('manager shows level rows, usage count, and reorder actions', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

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
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/Livewire/DistributionAreaLevelManagerTest.php --filter=manager_shows`
Expected: FAIL because the component view does not exist yet.

- [ ] **Step 3: Implement the Blade view**

```blade
<div class="space-y-6">
    <div class="flex justify-between items-center flex-wrap gap-4">
        <h2 class="text-3xl font-bold">🗺️ Verbreitungsgebiet-Ebenen</h2>
        <button wire:click="openCreateModal" class="btn btn-primary">+ Neue Ebene</button>
    </div>

    <div class="overflow-x-auto">
        <table class="table w-full">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Beschreibung</th>
                    <th>Reihenfolge</th>
                    <th>Nutzung</th>
                    <th>Aktionen</th>
                </tr>
            </thead>
            <tbody>
                {{-- rows with edit / moveUp / moveDown buttons --}}
            </tbody>
        </table>
    </div>

    {{-- modal with name, description, sort_order, save/cancel --}}
</div>
```

UI details to include:

- use the same modal styling as the existing manager views
- show `—` for empty descriptions
- disable or no-op top/bottom reorder buttons gracefully
- show validation errors next to the relevant fields

- [ ] **Step 4: Run the component test file to verify all behavior passes**

Run: `php artisan test tests/Feature/Livewire/DistributionAreaLevelManagerTest.php -v`
Expected: PASS.

- [ ] **Step 5: Run a final focused regression pass**

Run: `php artisan test tests/Feature/Livewire/DistributionAreaManagerTest.php tests/Feature/Livewire/DistributionAreaLevelManagerTest.php tests/Feature/DashboardTest.php -v`
Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add resources/views/livewire/distribution-area-level-manager.blade.php tests/Feature/Livewire/DistributionAreaLevelManagerTest.php
git commit -m "feat: add distribution area level admin interface"
```

## Final Verification Checklist

- [ ] `php artisan test tests/Feature/DashboardTest.php --filter=distribution_area_levels`
- [ ] `php artisan test tests/Feature/Livewire/DistributionAreaLevelManagerTest.php -v`
- [ ] `php artisan test tests/Feature/Livewire/DistributionAreaManagerTest.php tests/Feature/Livewire/DistributionAreaLevelManagerTest.php tests/Feature/DashboardTest.php -v`
- [ ] Verify the admin sidebar shows the new link and the page loads under `/admin/distribution-area-levels`
- [ ] Verify create, edit, and move actions work manually in the browser if a local dev server is already available
