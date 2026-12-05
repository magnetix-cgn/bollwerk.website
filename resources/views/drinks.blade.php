@extends('layout')
@section('content')
<section class="page-head shell">
    <p class="eyebrow">{{ __('BOLLWERK KÖLN · BAR') }}</p>
    <h1>{{ __('GETRÄNKE &') }}<br><span>{{ __('PREISE.') }}</span></h1>
    <p>{{ __('Von Wasser und Kölsch bis zu Longdrinks, Flaschen und Buckets.') }}</p>
    <p class="drinks-note">{{ __('Dies ist unsere Standardpreisliste. Abweichungen und Specials sind möglich. Es gilt die im Club ausgehängte oder ausliegende Preisliste.') }}</p>
    <nav class="actions" aria-label="{{ __('Getränkekategorien') }}">
        @foreach(config('drinks.sections') as $section)
        <a class="button outline" href="#{{ $section['id'] }}">{{ __($section['title']) }}</a>
        @endforeach
    </nav>
</section>
<div class="shell drinks-grid">
    @foreach(config('drinks.sections') as $section)
    <section class="drinks-section" id="{{ $section['id'] }}" aria-labelledby="{{ $section['id'] }}-title">
        <h2 id="{{ $section['id'] }}-title">{{ __($section['title']) }}</h2>
        <table class="drinks-table">
            <caption class="visually-hidden">{{ __($section['title']) }}</caption>
            <thead><tr><th scope="col">{{ __('Getränk') }}</th><th scope="col">{{ __('Menge') }}</th><th scope="col">{{ __('Preis') }}</th></tr></thead>
            <tbody>
                @foreach($section['items'] as [$name, $volume, $cents, $description])
                <tr><th scope="row">{{ __($name) }}@if($description)<span>{{ __($description) }}</span>@endif</th><td>{{ app()->getLocale() === 'en' ? str_replace(',', '.', $volume) : $volume }}</td><td>{{ number_format($cents / 100, 2, app()->getLocale() === 'en' ? '.' : ',', '') }} €</td></tr>
                @endforeach
            </tbody>
        </table>
        @if($section['id'] === 'longdrinks')
        <p class="drinks-note">{{ __('Extra-Shot im Longdrink: +3,00 €.') }}</p>
        @elseif($section['id'] === 'bottles')
        <p class="drinks-note">{{ __('Alle Spirituosen-Buckets enthalten 2 Liter Mischgetränke oder 4 Dosen Red Bull. Jeder weitere Liter Mischgetränk kostet 10,00 €.') }}</p>
        @endif
    </section>
    @endforeach
</div>
@endsection
