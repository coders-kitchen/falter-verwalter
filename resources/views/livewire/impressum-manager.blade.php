<div class="space-y-6 max-w-4xl">
    <div class="space-y-2">
        <h2 class="text-3xl font-bold">Impressum</h2>
        <p class="text-base-content/70">
            Pflegen Sie hier die öffentlich sichtbaren Anbieter- und Kontaktdaten für die gesamte Website.
        </p>
    </div>

    <div class="card bg-base-200 shadow-sm">
        <div class="card-body">
            <form wire:submit="save" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="form-control md:col-span-2">
                        <label class="label">
                            <span class="label-text font-semibold">Anbieter *</span>
                        </label>
                        <input
                            wire:model="form.publisher_name"
                            type="text"
                            class="input input-bordered @error('form.publisher_name') input-error @enderror"
                        />
                        @error('form.publisher_name')
                            <span class="text-error text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-control md:col-span-2">
                        <label class="label">
                            <span class="label-text font-semibold">Straße und Hausnummer *</span>
                        </label>
                        <input
                            wire:model="form.street_address"
                            type="text"
                            class="input input-bordered @error('form.street_address') input-error @enderror"
                        />
                        @error('form.street_address')
                            <span class="text-error text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Postleitzahl *</span>
                        </label>
                        <input
                            wire:model="form.postal_code"
                            type="text"
                            class="input input-bordered @error('form.postal_code') input-error @enderror"
                        />
                        @error('form.postal_code')
                            <span class="text-error text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Ort *</span>
                        </label>
                        <input
                            wire:model="form.city"
                            type="text"
                            class="input input-bordered @error('form.city') input-error @enderror"
                        />
                        @error('form.city')
                            <span class="text-error text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">E-Mail-Adresse *</span>
                        </label>
                        <input
                            wire:model="form.email"
                            type="email"
                            class="input input-bordered @error('form.email') input-error @enderror"
                        />
                        @error('form.email')
                            <span class="text-error text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Telefon</span>
                            <span class="label-text-alt">optional</span>
                        </label>
                        <input
                            wire:model="form.phone"
                            type="text"
                            class="input input-bordered @error('form.phone') input-error @enderror"
                        />
                        @error('form.phone')
                            <span class="text-error text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-semibold">Ergänzende Hinweise</span>
                        <span class="label-text-alt">optional</span>
                    </label>
                    <textarea
                        wire:model="form.supplementary_text"
                        rows="6"
                        class="textarea textarea-bordered @error('form.supplementary_text') textarea-error @enderror"
                    ></textarea>
                    <label class="label">
                        <span class="label-text-alt">Zusätzliche rechtliche Hinweise oder Freitext.</span>
                    </label>
                    @error('form.supplementary_text')
                        <span class="text-error text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="btn btn-primary">
                        Speichern
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
