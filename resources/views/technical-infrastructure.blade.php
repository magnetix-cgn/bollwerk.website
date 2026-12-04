@extends('layout')
@section('title', __('Technische Infrastruktur · Bollwerk Köln'))
@section('content')
@php($inventory = config('technical_inventory'))
<section class="page-head shell technical-head">
    <p class="eyebrow">{{ __('BOLLWERK KÖLN · TECHNIK') }}</p>
    <h1>{{ __('TECHNISCHE') }}<br><span>{{ __('INFRASTRUKTUR.') }}</span></h1>
    <p>{{ __('Sound, Licht und Netzwerk für deine Veranstaltungsplanung im Bollwerk.') }}</p>
    <nav class="actions" aria-label="{{ __('Technikbereiche') }}">
        @foreach ($inventory['sections'] as $section)
        <a class="button outline" href="#{{ $section['id'] }}">{{ __($section['title']) }}</a>
        @endforeach
    </nav>
</section>
<section class="shell section technical-overview" aria-labelledby="inventory-title">
    <div class="prose">
        <h2 id="inventory-title">{{ __('Die Ausstattung im Überblick.') }}</h2>
        <p>{{ __('Diese Übersicht zeigt den erfassten Gerätebestand. Welche Geräte für dein Event eingesetzt werden können, stimmen wir vorab gemeinsam ab.') }}</p>
        <p class="source-note">{{ __('Inventar geprüft am :checked. Die zugrunde liegenden Einträge wurden zuletzt am :updated aktualisiert. Eine aktuelle Bestands- oder Funktionsprüfung vor Ort ist damit nicht bestätigt.', ['checked' => __($inventory['checked_on']), 'updated' => __($inventory['inventory_updated_on'])]) }}</p>
    </div>
    <dl class="technical-totals">
        @foreach ($inventory['sections'] as $section)
        <div><dt>{{ __($section['title']) }}</dt><dd>{{ array_sum(array_column($section['items'], 'quantity')) }} <span>{{ __('Geräte') }}</span></dd></div>
        @endforeach
    </dl>
</section>
@foreach ($inventory['sections'] as $section)
<section class="shell section technical-section" id="{{ $section['id'] }}" aria-labelledby="{{ $section['id'] }}-title">
    <div class="section-heading"><div><p class="eyebrow">{{ __('TECHNISCHE AUSSTATTUNG') }}</p><h2 id="{{ $section['id'] }}-title">{{ __($section['title']) }}</h2></div><p>{{ __($section['description']) }}</p></div>
    <ul class="technical-list">
        @foreach ($section['items'] as $item)
        <li class="technical-item">
            <span class="technical-quantity" aria-label="{{ __(':count Stück', ['count' => $item['quantity']]) }}">{{ $item['quantity'] }} ×</span>
            <div><h3>{{ $item['manufacturer'] }} {{ $item['model'] }}</h3><p>{{ __($item['type']) }}</p>@if($item['note'])<p class="technical-note">{{ __($item['note']) }}</p>@endif</div>
        </li>
        @endforeach
    </ul>
    @if($section['id'] === 'netzwerk')
    <p class="source-note">{{ __('Die Liste beschreibt den erfassten Gerätebestand. Verkabelung, Port-Zuordnung und nutzbare Verbindungen werden für die jeweilige Produktion abgestimmt.') }}</p>
    @endif
</section>
@endforeach
<section class="shell section prose"><h2>{{ __('Technik für dein Event abstimmen.') }}</h2><p>{{ __('Nenne uns dein Veranstaltungskonzept und deine Anforderungen an Ton, Licht, Visuals und Netzwerk.') }}</p><div class="actions"><a class="button primary" href="{{ \App\Support\Language::url('/kontakt') }}">{{ __('Kontakt & Anfahrt') }}</a><a class="button outline" href="{{ \App\Support\Language::url('/mieten') }}">{{ __('Club mieten') }}</a></div></section>
@endsection
