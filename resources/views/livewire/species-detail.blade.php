@php
    $scalarValue = static fn ($value) => filled($value) ? $value : '—';

    $hibernationLabel = match ($species->hibernation_stage) {
        'egg' => 'Ei',
        'larva' => 'Raupe',
        'pupa' => 'Puppe',
        'adult' => 'Imago',
        default => '—',
    };

    $phagyLabel = static fn ($value) => match ($value) {
        'monophag' => 'Monophag',
        'oligophag' => 'Oligophag',
        'polyphag' => 'Polyphag',
        'unbekannt' => 'Unbekannt',
        default => '—',
    };

    $nectarAssignmentCount = $species->primaryNectarPlants->count()
        + $species->secondaryNectarPlants->count()
        + $species->primaryNectarGenera->count()
        + $species->secondaryNectarGenera->count();

    $larvalAssignmentCount = $species->primaryLarvalHostPlants->count()
        + $species->secondaryLarvalHostPlants->count()
        + $species->primaryLarvalHostGenera->count()
        + $species->secondaryLarvalHostGenera->count();
@endphp

<div class="space-y-6">
    <div class="text-sm breadcrumbs">
        <ul>
            <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('admin.species.index') }}">Arten</a></li>
            <li>{{ $species->name }}</li>
        </ul>
    </div>

    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div class="space-y-2">
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-3xl font-bold">{{ $species->name }}</h1>
                <span class="badge badge-outline badge-lg">{{ $scalarValue($species->size_category) }}</span>
            </div>
            <p class="text-base text-base-content/70 italic">{{ $scalarValue($species->scientific_name) }}</p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.species.index') }}" class="btn btn-ghost">Zur Übersicht</a>
            <button type="button" class="btn btn-info">Bearbeiten</button>
            <a href="{{ route('admin.generations.index', $species) }}" class="btn btn-success">Generationen</a>
            <a href="{{ route('admin.speciesDistributionAreas.index', $species) }}" class="btn btn-success">Verbreitungsgebiete</a>
            <a href="{{ route('admin.speciesPlants.index', $species) }}" class="btn btn-success">Pflanzen</a>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-[2fr,1fr]">
        <div class="space-y-6">
            <div class="card bg-base-100 border border-base-300">
                <div class="card-body space-y-4">
                    <h2 class="card-title">Steckbrief</h2>
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <p class="text-sm font-semibold text-base-content/60">Familie</p>
                            <p>{{ $scalarValue($species->genus?->subfamily?->family?->name ?? $species->family?->name) }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-base-content/60">Gattung</p>
                            <p>{{ $scalarValue($species->genus?->name) }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-base-content/60">Unterfamilie</p>
                            <p>{{ $scalarValue($species->genus?->subfamily?->name) }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-base-content/60">Tribus</p>
                            <p>{{ $scalarValue($species->genus?->tribe?->name) }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-base-content/60">Überwinterung</p>
                            <p>{{ $hibernationLabel }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-base-content/60">Generationen pro Jahr</p>
                            <p>{{ $scalarValue($species->generations_per_year) }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-base-content/60">Phagie-Stufe Adulte</p>
                            <p>{{ $phagyLabel($species->adult_phagy_level) }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-base-content/60">Phagie-Stufe Raupe</p>
                            <p>{{ $phagyLabel($species->larval_phagy_level) }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <p class="text-sm font-semibold text-base-content/60">Taxonomiepfad</p>
                            <p>{{ $species->genus?->hierarchyPath() ?: '—' }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <p class="text-sm font-semibold text-base-content/60">Besondere Merkmale</p>
                            <p>{{ $scalarValue($species->special_features) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div class="card bg-base-100 border border-base-300">
                    <div class="card-body">
                        <h2 class="card-title">Tags</h2>
                        @if($species->tags->isNotEmpty())
                            <div class="flex flex-wrap gap-2">
                                @foreach($species->tags as $tag)
                                    <span class="badge badge-outline">{{ $tag->name }}</span>
                                @endforeach
                            </div>
                        @else
                            <p class="text-sm text-base-content/60">Keine Tags zugewiesen.</p>
                        @endif
                    </div>
                </div>

                <div class="card bg-base-100 border border-base-300">
                    <div class="card-body">
                        <h2 class="card-title">Lebensräume</h2>
                        @if($species->habitats->isNotEmpty())
                            <div class="flex flex-wrap gap-2">
                                @foreach($species->habitats->sortBy('name') as $habitat)
                                    <span class="badge badge-neutral">{{ $habitat->name }}</span>
                                @endforeach
                            </div>
                        @else
                            <p class="text-sm text-base-content/60">Keine Lebensräume zugewiesen.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card bg-base-100 border border-base-300">
                <div class="card-body">
                    <h2 class="card-title">Verknüpfungen</h2>
                    <div class="stats stats-vertical shadow-none">
                        <div class="stat px-0">
                            <div class="stat-title">Generationen</div>
                            <div class="stat-value text-3xl">{{ $species->generations->count() }}</div>
                        </div>
                        <div class="stat px-0">
                            <div class="stat-title">Verbreitungsgebiete</div>
                            <div class="stat-value text-3xl">{{ $species->distributionAreas->count() }}</div>
                        </div>
                        <div class="stat px-0">
                            <div class="stat-title">Nektarzuordnungen</div>
                            <div class="stat-value text-3xl">{{ $nectarAssignmentCount }}</div>
                        </div>
                        <div class="stat px-0">
                            <div class="stat-title">Futterpflanzenzuordnungen</div>
                            <div class="stat-value text-3xl">{{ $larvalAssignmentCount }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
