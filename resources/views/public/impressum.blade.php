@extends('layouts.public')

@section('title', 'Impressum - Falter Verwalter')

@section('content')
    <div class="max-w-3xl mx-auto space-y-8">
        <div class="space-y-3">
            <h1 class="text-4xl font-bold">Impressum</h1>
            <p class="text-base-content/70">
                Gesetzlich erforderliche Anbieter- und Kontaktinformationen.
            </p>
        </div>

        @if($legalNotice)
            <div class="card bg-base-200 shadow-sm">
                <div class="card-body space-y-6">
                    <section class="space-y-2">
                        <h2 class="text-lg font-semibold">Anbieter</h2>
                        <p class="font-medium">{{ $legalNotice->publisher_name }}</p>
                    </section>

                    <section class="space-y-2">
                        <h2 class="text-lg font-semibold">Anschrift</h2>
                        <p>{{ $legalNotice->street_address }}</p>
                        <p>{{ $legalNotice->postal_code }} {{ $legalNotice->city }}</p>
                    </section>

                    <section class="space-y-2">
                        <h2 class="text-lg font-semibold">Kontakt</h2>
                        <p>
                            <a class="link link-primary" href="mailto:{{ $legalNotice->email }}">{{ $legalNotice->email }}</a>
                        </p>
                        @if($legalNotice->phone)
                            <p>{{ $legalNotice->phone }}</p>
                        @endif
                    </section>

                    @if($legalNotice->supplementary_text)
                        <section class="space-y-2">
                            <h2 class="text-lg font-semibold">Weitere Angaben</h2>
                            <div class="prose max-w-none whitespace-pre-line">{{ $legalNotice->supplementary_text }}</div>
                        </section>
                    @endif
                </div>
            </div>
        @else
            <div class="alert">
                <span>Das Impressum wird derzeit vorbereitet. Bitte versuchen Sie es später erneut.</span>
            </div>
        @endif
    </div>
@endsection
