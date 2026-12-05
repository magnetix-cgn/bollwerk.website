@extends('layout')
@section('content')
@php
    $document = json_decode(file_get_contents(resource_path('content/legal/privacy.de.json')), true, 512, JSON_THROW_ON_ERROR);
    $replacements = [
        ':club_name' => config('legal.club.name'),
        ':club_street' => config('legal.club.street'),
        ':club_city' => config('legal.club.city'),
        ':club_director' => config('legal.club.director'),
        ':club_register' => config('legal.club.register'),
        ':club_privacy_email' => config('legal.club.privacy_email') ?? 'Noch zu bestätigen; keine bestätigte Datenschutz-E-Mail-Adresse vorhanden.',
        ':website_name' => config('legal.website.name'),
        ':website_street' => config('legal.website.street'),
        ':website_city' => config('legal.website.city'),
        ':website_email' => config('legal.website.contact_email'),
    ];
@endphp
<section class="page-head shell" lang="de"><p class="eyebrow">BOLLWERK COLOGNE</p><h1>DATENSCHUTZ</h1></section>
<article class="shell section narrow prose legal-document" lang="de" aria-label="Datenschutzerklärung">
    @include('legal.review-notice')
    <p>Der vollständige Rechtstext liegt derzeit auf Deutsch vor.</p>
    <nav aria-label="Inhaltsverzeichnis"><ol>
        @foreach($document['sections'] as $section)<li><a href="#datenschutz-{{ $section['number'] }}">{{ $section['title'] }}</a></li>@endforeach
    </ol></nav>
    @foreach($document['sections'] as $section)
    <section aria-labelledby="datenschutz-{{ $section['number'] }}">
        <h2 id="datenschutz-{{ $section['number'] }}">{{ $section['number'] }}. {{ $section['title'] }}</h2>
        {!! \Illuminate\Support\Str::markdown(strtr($section['body'], $replacements), ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
    </section>
    @endforeach
    <p>Clubbetreiber: {{ config('legal.club.name') }}<br>Webseitenbetrieb und Veranstaltungsdaten: {{ config('legal.website.name') }}</p>
    <p>Version {{ $document['version'] }} · Stand: {{ $document['date'] }}</p>
</article>
@endsection
