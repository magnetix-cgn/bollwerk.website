@extends('layout')
@section('title', $event['title'].' · Bollwerk Köln')
@section('content')
<article class="shell event-detail"><a class="back-link" href="/programm">Zurück zum Programm</a><p class="eyebrow">{{ $event['category'] }}</p><h1>{{ $event['title'] }}</h1><div class="detail-facts"><div><span>DATUM</span><strong>{{ $event['date'] }}</strong></div><div><span>BEGINN</span><strong>{{ $event['time'] }}</strong></div>@if($event['end'])<div><span>ENDE</span><strong>{{ $event['end']->format('d.m.Y · H:i') }} Uhr</strong></div>@endif<div><span>ORT</span><strong>Bollwerk Köln</strong></div></div>
@if($event['status_label'])<p class="notice">{{ $event['status_label'] }} · Bitte beachte die Hinweise des Veranstalters.</p>@endif
<div class="detail-columns"><div>
@if(isset($event['artwork']))
<figure class="event-poster"><a href="{{ $event['artwork']['image'] }}" aria-label="Veranstaltungsmotiv in voller Größe öffnen"><img src="{{ $event['artwork']['image'] }}" alt="{{ $event['artwork']['alt'] }}" width="{{ $event['artwork']['width'] }}" height="{{ $event['artwork']['height'] }}" decoding="async"></a><figcaption>Veranstaltungsmotiv · {{ $event['source']['name'] }}</figcaption></figure>
@endif
@if(isset($event['brand']))<img class="event-brand detail-brand" src="{{ $event['brand']['image'] }}" alt="{{ $event['brand']['alt'] }}" width="{{ $event['brand']['width'] }}" height="{{ $event['brand']['height'] }}">@endif
<div class="prose"><h2>Über die Veranstaltung</h2><p>{{ $event['description'] }}</p><p>Hohenzollernring 89–93, 50672 Köln. Informationen zu Einlass, Tickets und kurzfristigen Änderungen findest du bei der verlinkten Veranstaltungsquelle.</p><a class="button outline" href="/kontakt">Anfahrt zum Bollwerk</a></div></div><aside class="source-card"><p class="eyebrow">VERANSTALTUNGSINFOS</p><h2>Alle Details direkt<br>an der Quelle.</h2><p>{{ $event['source']['name'] }}</p><a class="external-url" href="{{ $event['source']['url'] }}" rel="noreferrer">{{ $event['source']['url'] }}</a><details><summary>Eintrag im EventRadar</summary><a class="external-url" href="{{ $event['url'] }}">{{ $event['url'] }}</a></details></aside></div>
@include('components.snapshot-note')
</article>
@endsection
