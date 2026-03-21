<div class="space-y-6">
    <div class="flex justify-between items-center flex-wrap gap-4">
        <h2 class="text-3xl font-bold">🗺️ Verbreitungsgebiet-Ebenen</h2>
        <button wire:click="openCreateModal" class="btn btn-primary">
            + Neue Ebene
        </button>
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
                @forelse($items as $item)
                    <tr class="hover">
                        <td class="font-semibold">{{ $item->name }}</td>
                        <td>{{ $item->description ?: '—' }}</td>
                        <td>{{ $item->sort_order }}</td>
                        <td>
                            <span class="badge {{ $item->distribution_areas_count > 0 ? 'badge-primary' : 'badge-ghost' }}">
                                {{ $item->distribution_areas_count }}
                            </span>
                        </td>
                        <td class="space-x-2">
                            <button wire:click="openEditModal({{ $item->id }})" class="btn btn-xs btn-info">
                                Bearbeiten
                            </button>
                            <button wire:click="moveUp({{ $item->id }})" class="btn btn-xs btn-ghost">
                                Nach oben
                            </button>
                            <button wire:click="moveDown({{ $item->id }})" class="btn btn-xs btn-ghost">
                                Nach unten
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-8 text-gray-500">
                            Keine Ebenen gefunden
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($showModal)
        <div class="fixed inset-0 bg-black/25 flex items-center justify-center z-50">
            <div class="modal-box w-11/12 max-w-2xl max-h-96 overflow-y-auto">
                <h3 class="text-lg font-bold mb-4">
                    {{ $level ? 'Ebene bearbeiten' : 'Neue Ebene' }}
                </h3>

                <form wire:submit="save" class="space-y-4">
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Name *</span>
                        </label>
                        <input
                            wire:model="form.name"
                            type="text"
                            class="input input-bordered @error('form.name') input-error @enderror"
                        />
                        @error('form.name')
                            <span class="text-error text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Beschreibung</span>
                        </label>
                        <textarea
                            wire:model="form.description"
                            class="textarea textarea-bordered"
                            rows="3"
                        ></textarea>
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Reihenfolge *</span>
                        </label>
                        <input
                            wire:model="form.sort_order"
                            type="number"
                            min="1"
                            class="input input-bordered @error('form.sort_order') input-error @enderror"
                        />
                        @error('form.sort_order')
                            <span class="text-error text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex gap-4 justify-end mt-8">
                        <button type="button" wire:click="closeModal" class="btn btn-ghost">
                            Abbrechen
                        </button>
                        <button type="submit" class="btn btn-primary">
                            Speichern
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
