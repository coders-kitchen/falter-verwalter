<?php

namespace App\Livewire;

use App\Models\Species;
use Livewire\Component;

class SpeciesDetail extends Component
{
    public Species $species;

    public function mount(Species $species): void
    {
        $this->species = $species->load([
            'family',
            'genus.subfamily.family',
            'genus.tribe',
            'tags',
            'habitats',
            'distributionAreas',
            'generations',
            'primaryNectarPlants',
            'secondaryNectarPlants',
            'primaryNectarGenera',
            'secondaryNectarGenera',
            'primaryLarvalHostPlants',
            'secondaryLarvalHostPlants',
            'primaryLarvalHostGenera',
            'secondaryLarvalHostGenera',
        ]);
    }

    public function render()
    {
        return view('livewire.species-detail');
    }
}
