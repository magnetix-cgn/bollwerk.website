@extends('layout')
@section('title', __('Brandschutz im Bollwerk · Bollwerk Köln'))
@section('content')
<section class="page-head shell"><p class="eyebrow">EVENTHACKER × BOLLWERK</p><h1>{{ __('BRANDSCHUTZ') }}<br>{{ __('IM') }} <span>BOLLWERK.</span></h1><p>{{ __('Fachartikel und Präsentation für das Club-Team, Veranstalter und Produktionen.') }}</p></section>
<section class="shell section content-grid fire-safety-links" aria-label="{{ __('Artikel und Präsentation zum Brandschutz') }}">
    <article class="source-card"><p class="eyebrow">{{ __('ARTIKEL · EVENTHACKER') }}</p><h2>{{ __('Gesetzliche Anforderungen an Brandschutzunterweisungen') }}</h2><p>{{ __('Der Fachartikel behandelt Rechtsgrundlagen, Unterweisung und Dokumentation im Clubbetrieb.') }}</p><a class="external-url" href="https://eventhacker.de/safety/brandschutzunterweisung-rechtliche-anforderungen">https://eventhacker.de/safety/brandschutzunterweisung-rechtliche-anforderungen</a></article>
    <article class="source-card"><p class="eyebrow">{{ __('PRÄSENTATION · HTKI') }}</p><h2>{{ __('Brandschutz im Club') }}</h2><p>{{ __('Die Schulungspräsentation von Eventhacker × Bollwerk enthält Szenarien und ein interaktives Quiz.') }}</p><a class="external-url" href="https://htki.de/presentations/club-fire-safety/?browse=1#01">https://htki.de/presentations/club-fire-safety/?browse=1#01</a><p class="source-note">{{ __('Bitte beachte den in der Präsentation ausgewiesenen Stand der örtlichen fachlichen Freigabe.') }}</p></article>
<p class="source-note">{{ __('Die verlinkten Inhalte sind auf Deutsch.') }}</p></section>
@endsection
