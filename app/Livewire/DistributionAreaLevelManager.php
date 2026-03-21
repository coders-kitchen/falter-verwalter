<?php

namespace App\Livewire;

use App\Models\DistributionAreaLevel;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Livewire\Component;

class DistributionAreaLevelManager extends Component
{
    public $showModal = false;
    public ?DistributionAreaLevel $level = null;

    public array $form = [
        'name' => '',
        'description' => '',
        'sort_order' => 1,
    ];

    protected function rules(): array
    {
        return [
            'form.name' => 'required|string|max:255',
            'form.description' => 'nullable|string',
            'form.sort_order' => 'required|integer|min:1',
        ];
    }

    public function render()
    {
        return view('livewire.distribution-area-level-manager', [
            'items' => $this->orderedLevels(),
        ]);
    }

    public function openCreateModal(): void
    {
        $this->level = null;
        $this->form = [
            'name' => '',
            'description' => '',
            'sort_order' => $this->nextSortOrder(),
        ];
        $this->showModal = true;
        $this->resetErrorBag();
    }

    public function openEditModal(DistributionAreaLevel $level): void
    {
        $this->level = $level;
        $this->form = [
            'name' => $level->name,
            'description' => $level->description ?? '',
            'sort_order' => $level->sort_order,
        ];
        $this->showModal = true;
        $this->resetErrorBag();
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->level = null;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $validated = $this->validate()['form'];
        $targetSortOrder = (int) $validated['sort_order'];

        if ($this->level) {
            $originalSortOrder = (int) $this->level->sort_order;

            $this->level->update([
                'name' => $validated['name'],
                'description' => $validated['description'],
                'sort_order' => $targetSortOrder,
            ]);

            if ($targetSortOrder !== $originalSortOrder) {
                $this->repositionLevel($this->level->fresh(), $targetSortOrder);
            }
        } else {
            $level = DistributionAreaLevel::create([
                'name' => $validated['name'],
                'description' => $validated['description'],
                'sort_order' => $targetSortOrder,
                'code' => $this->generateUniqueCode($validated['name']),
                'map_role' => DistributionAreaLevel::MAP_ROLE_DETAIL,
            ]);

            if ($targetSortOrder !== $this->nextSortOrder() - 1) {
                $this->repositionLevel($level, $targetSortOrder);
            }
        }

        $this->closeModal();
    }

    public function moveUp(int $levelId): void
    {
        $items = $this->orderedLevels()->values();
        $index = $items->search(fn (DistributionAreaLevel $item) => $item->id === $levelId);

        if (! is_int($index) || $index === 0) {
            return;
        }

        $current = $items[$index];
        $previous = $items[$index - 1];

        $currentOrder = $current->sort_order;
        $current->update(['sort_order' => $previous->sort_order]);
        $previous->update(['sort_order' => $currentOrder]);
    }

    public function moveDown(int $levelId): void
    {
        $items = $this->orderedLevels()->values();
        $index = $items->search(fn (DistributionAreaLevel $item) => $item->id === $levelId);

        if (! is_int($index) || $index === $items->count() - 1) {
            return;
        }

        $current = $items[$index];
        $next = $items[$index + 1];

        $currentOrder = $current->sort_order;
        $current->update(['sort_order' => $next->sort_order]);
        $next->update(['sort_order' => $currentOrder]);
    }

    private function orderedLevels(): Collection
    {
        return DistributionAreaLevel::query()
            ->withCount('distributionAreas')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    private function nextSortOrder(): int
    {
        return ((int) DistributionAreaLevel::query()->max('sort_order')) + 1;
    }

    private function generateUniqueCode(string $name): string
    {
        $base = Str::slug($name, '-') ?: 'level';
        $code = $base;
        $suffix = 2;

        while (DistributionAreaLevel::query()->where('code', $code)->exists()) {
            $code = $base . '-' . $suffix;
            $suffix++;
        }

        return $code;
    }

    private function repositionLevel(DistributionAreaLevel $level, int $targetPosition): void
    {
        $levels = $this->orderedLevels()
            ->reject(fn (DistributionAreaLevel $item) => $item->id === $level->id)
            ->values();

        $insertIndex = max(0, min($levels->count(), $targetPosition - 1));
        $levels->splice($insertIndex, 0, [$level->fresh()]);

        foreach ($levels->values() as $index => $item) {
            $item->update(['sort_order' => $index + 1]);
        }
    }
}
