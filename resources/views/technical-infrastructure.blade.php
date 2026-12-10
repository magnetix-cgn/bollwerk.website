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
@include('components.technical-sections')
<section class="shell section prose"><h2>{{ __('Technik für dein Event abstimmen.') }}</h2><p>{{ __('Nenne uns dein Veranstaltungskonzept und deine Anforderungen an Ton, Licht, Visuals und Netzwerk.') }}</p><div class="actions"><a class="button primary" href="{{ \App\Support\Language::url('/kontakt') }}">{{ __('Kontakt & Anfahrt') }}</a><a class="button outline" href="{{ \App\Support\Language::url('/mieten') }}">{{ __('Club mieten') }}</a></div></section>
@endsection
