@extends('layout')
@section('content')
<section class="page-head shell" lang="de"><p class="eyebrow">BOLLWERK COLOGNE</p><h1>IMPRESSUM</h1></section>
<article class="shell section narrow prose" lang="de">
    @include('legal.review-notice')
    <h2>Clubbetreiber</h2>
    <address>{{ config('legal.club.name') }}<br>{{ config('legal.club.street') }}<br>{{ config('legal.club.city') }}<br>Deutschland</address>
    <p>Geschäftsführerin laut Quellentwurf: {{ config('legal.club.director') }}<br>Handelsregister laut Quellentwurf: {{ config('legal.club.register') }}.</p>
    <p>Geschäftsführung, Registerangaben und rechtliche Kontaktadresse sind für die endgültige Fassung zu bestätigen. Eine bestätigte Kontakt-E-Mail-Adresse des Clubbetreibers liegt noch nicht vor.</p>
    <h2>Webseitenbetrieb und Veranstaltungsdaten</h2>
    <address>{{ config('legal.website.name') }}<br>{{ config('legal.website.street') }}<br>{{ config('legal.website.city') }}<br>Deutschland</address>
    <p>Geschäftsführer: {{ config('legal.website.director') }}<br>Handelsregister: {{ config('legal.website.register') }}<br>Umsatzsteuer-Identifikationsnummer: {{ config('legal.website.vat_id') }}</p>
    <p>Telefon: {{ config('legal.website.phone') }}<br>E-Mail: <a href="mailto:{{ config('legal.website.contact_email') }}">{{ config('legal.website.contact_email') }}</a></p>
    <p>Der Betrieb, die Pflege und Bereitstellung dieser Webseite sowie die Verwaltung und Veröffentlichung der Veranstaltungsdaten erfolgen durch {{ config('legal.website.name') }}.</p>
    <p><a href="https://eventhacker.de">https://eventhacker.de</a><br><a href="{{ config('legal.website.url') }}">{{ config('legal.website.url') }}</a><br><a href="{{ config('legal.website.event_data_url') }}">{{ config('legal.website.event_data_url') }}</a></p>
    <h2>Mediennachweise</h2>
    <p>Bilder und Video: @include('components.media-credit', ['credit' => config('media_credits.club')])</p>
    <p>Drohnenvideo: @include('components.media-credit', ['credit' => config('media_credits.drone')])</p>
    <p>Weitere Urheberangaben der Veranstaltungsbilder und der Club-Medien bleiben bei den jeweiligen Inhalten erhalten.</p>
</article>
@endsection
