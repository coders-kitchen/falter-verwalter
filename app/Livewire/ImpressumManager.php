<?php

namespace App\Livewire;

use App\Models\LegalNotice;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ImpressumManager extends Component
{
    public ?LegalNotice $legalNotice = null;

    public array $form = [
        'publisher_name' => '',
        'street_address' => '',
        'postal_code' => '',
        'city' => '',
        'email' => '',
        'phone' => '',
        'supplementary_text' => '',
    ];

    public function mount(): void
    {
        abort_unless(Auth::user()?->isAdmin(), 403);

        $this->loadForm();
    }

    protected function rules(): array
    {
        return [
            'form.publisher_name' => 'required|string|max:255',
            'form.street_address' => 'required|string|max:255',
            'form.postal_code' => 'required|string|max:32',
            'form.city' => 'required|string|max:255',
            'form.email' => 'required|email|max:255',
            'form.phone' => 'nullable|string|max:100',
            'form.supplementary_text' => 'nullable|string',
        ];
    }

    protected function messages(): array
    {
        return [
            'form.publisher_name.required' => 'Bitte den Namen des Anbieters eingeben.',
            'form.street_address.required' => 'Bitte die Straße und Hausnummer eingeben.',
            'form.postal_code.required' => 'Bitte die Postleitzahl eingeben.',
            'form.city.required' => 'Bitte den Ort eingeben.',
            'form.email.required' => 'Bitte eine E-Mail-Adresse eingeben.',
            'form.email.email' => 'Bitte eine gültige E-Mail-Adresse eingeben.',
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'form.publisher_name' => 'Anbieter',
            'form.street_address' => 'Straße und Hausnummer',
            'form.postal_code' => 'Postleitzahl',
            'form.city' => 'Ort',
            'form.email' => 'E-Mail-Adresse',
            'form.phone' => 'Telefon',
            'form.supplementary_text' => 'Ergänzende Hinweise',
        ];
    }

    public function save(): void
    {
        abort_unless(Auth::user()?->isAdmin(), 403);

        $payload = $this->validate()['form'];

        $payload['phone'] = trim((string) ($payload['phone'] ?? '')) ?: null;
        $payload['supplementary_text'] = trim((string) ($payload['supplementary_text'] ?? '')) ?: null;

        if ($this->legalNotice) {
            $this->legalNotice->update($payload);
        } else {
            $this->legalNotice = LegalNotice::create($payload);
        }

        $this->loadForm();

        $this->dispatch('notify', message: 'Impressum gespeichert.');
    }

    public function render()
    {
        return view('livewire.impressum-manager');
    }

    private function loadForm(): void
    {
        $this->legalNotice = LegalNotice::current();

        if (! $this->legalNotice) {
            $this->form = [
                'publisher_name' => '',
                'street_address' => '',
                'postal_code' => '',
                'city' => '',
                'email' => '',
                'phone' => '',
                'supplementary_text' => '',
            ];

            return;
        }

        $this->form = [
            'publisher_name' => $this->legalNotice->publisher_name,
            'street_address' => $this->legalNotice->street_address,
            'postal_code' => $this->legalNotice->postal_code,
            'city' => $this->legalNotice->city,
            'email' => $this->legalNotice->email,
            'phone' => $this->legalNotice->phone ?? '',
            'supplementary_text' => $this->legalNotice->supplementary_text ?? '',
        ];
    }
}
