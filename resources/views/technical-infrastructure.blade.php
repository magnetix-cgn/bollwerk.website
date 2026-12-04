@extends('layout')
@section('title', 'Technische Infrastruktur · Bollwerk Köln')
@section('content')
@php($inventory = config('technical_inventory'))
<section class="page-head shell technical-head">
    <p class="eyebrow">BOLLWERK KÖLN · TECHNIK</p>
    <h1>TECHNISCHE<br><span>INFRASTRUKTUR.</span></h1>
    <p>Sound, Licht und Netzwerk für deine Veranstaltungsplanung im Bollwerk.</p>
    <nav class="actions" aria-label="Technikbereiche">
        @foreach ($inventory['sections'] as $section)
        <a class="button outline" href="#{{ $section['id'] }}">{{ $section['title'] }}</a>
        @endforeach
    </nav>
</section>
<section class="shell section technical-overview" aria-labelledby="inventory-title">
    <div class="prose">
        <h2 id="inventory-title">Die Ausstattung im Überblick.</h2>
        <p>Diese Übersicht zeigt den erfassten Gerätebestand. Welche Geräte für dein Event eingesetzt werden können, stimmen wir vorab gemeinsam ab.</p>
        <p class="source-note">Inventar geprüft am {{ $inventory['checked_on'] }}. Die zugrunde liegenden Einträge wurden zuletzt am {{ $inventory['inventory_updated_on'] }} aktualisiert. Eine aktuelle Bestands- oder Funktionsprüfung vor Ort ist damit nicht bestätigt.</p>
    </div>
    <dl class="technical-totals">
        @foreach ($inventory['sections'] as $section)
        <div><dt>{{ $section['title'] }}</dt><dd>{{ array_sum(array_column($section['items'], 'quantity')) }} <span>Geräte</span></dd></div>
        @endforeach
    </dl>
</section>
@foreach ($inventory['sections'] as $section)
<section class="shell section technical-section" id="{{ $section['id'] }}" aria-labelledby="{{ $section['id'] }}-title">
    <div class="section-heading"><div><p class="eyebrow">TECHNISCHE AUSSTATTUNG</p><h2 id="{{ $section['id'] }}-title">{{ $section['title'] }}</h2></div><p>{{ $section['description'] }}</p></div>
    <ul class="technical-list">
        @foreach ($section['items'] as $item)
        <li class="technical-item">
            <span class="technical-quantity" aria-label="{{ $item['quantity'] }} Stück">{{ $item['quantity'] }} ×</span>
            <div><h3>{{ $item['manufacturer'] }} {{ $item['model'] }}</h3><p>{{ $item['type'] }}</p>@if($item['note'])<p class="technical-note">{{ $item['note'] }}</p>@endif</div>
        </li>
        @endforeach
    </ul>
    @if($section['id'] === 'netzwerk')
    <p class="source-note">Die Liste beschreibt den erfassten Gerätebestand. Verkabelung, Port-Zuordnung und nutzbare Verbindungen werden für die jeweilige Produktion abgestimmt.</p>
    @endif
</section>
@endforeach
<section class="shell section prose"><h2>Technik für dein Event abstimmen.</h2><p>Nenne uns dein Veranstaltungskonzept und deine Anforderungen an Ton, Licht, Visuals und Netzwerk.</p><div class="actions"><a class="button primary" href="/kontakt">Kontakt &amp; Anfahrt</a><a class="button outline" href="/mieten">Club mieten</a></div></section>
@endsection
