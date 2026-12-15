@extends('layout')
@section('content')
<article class="shell event-detail"><a class="back-link" href="{{ \App\Support\Language::url('/programm') }}">{{ __('Zurück zum Programm') }}</a><p class="eyebrow">{{ $event['category'] }}</p><h1>{{ $event['title'] }}</h1><div class="detail-facts"><div><span>{{ __('DATUM') }}</span><strong>{{ $event['date'] }}</strong></div><div><span>{{ __('BEGINN') }}</span><strong>{{ $event['time'] }}</strong></div>@if($event['end'])<div><span>{{ __('ENDE') }}</span><strong>{{ $event['end']->locale(\App\Support\Language::dateLocale())->isoFormat('D MMMM YYYY · HH:mm') }}</strong></div>@endif<div><span>{{ __('ORT') }}</span><strong>{{ __('Bollwerk Köln') }}</strong></div></div>
@if($event['status_label'])<p class="notice">{{ $event['status_label'] }} · {{ __('Bitte beachte die Hinweise des Veranstalters.') }}</p>@endif
<div class="detail-columns"><div>
@if(isset($event['artwork']) && !isset($event['trailer']))
<figure class="event-poster"><a href="{{ $event['artwork']['image'] }}" aria-label="{{ __('Veranstaltungsmotiv in voller Größe öffnen') }}"><img src="{{ $event['artwork']['image'] }}" alt="{{ __($event['artwork']['alt']) }}" width="{{ $event['artwork']['width'] }}" height="{{ $event['artwork']['height'] }}" decoding="async"></a><figcaption>{{ __('Veranstaltungsmotiv') }} · {{ $event['artwork']['source_name'] ?? $event['source']['name'] }}@if(!empty($event['artwork']['source_url']))<br><a class="external-url" href="{{ $event['artwork']['source_url'] }}" rel="noreferrer">{{ $event['artwork']['source_url'] }}</a>@endif</figcaption></figure>
@endif
@if(isset($event['trailer']))
<figure class="event-trailer{{ !empty($event['trailer']['original_format']) ? ' event-trailer-original' : '' }}">
    <video controls playsinline preload="none" poster="{{ $event['trailer']['poster_landscape'] }}" aria-label="{{ $event['title'] }} · Trailer" data-responsive-trailer data-landscape="{{ $event['trailer']['landscape'] }}" data-portrait="{{ $event['trailer']['portrait'] }}" data-poster-landscape="{{ $event['trailer']['poster_landscape'] }}" data-poster-portrait="{{ $event['trailer']['poster_portrait'] }}">
        <source src="{{ $event['trailer']['portrait'] }}" media="(max-width: 767px)" type="video/mp4">
        <source src="{{ $event['trailer']['landscape'] }}" type="video/mp4">
        {{ __('Dein Browser unterstützt dieses Video nicht.') }}
        <a href="{{ url($event['trailer']['landscape']) }}">{{ url($event['trailer']['landscape']) }}</a>
    </video>
    <figcaption>{{ $event['title'] }} · Trailer
    @if(isset($event['trailer']['credit']))<br>{{ $event['trailer']['credit'] }}@endif
    </figcaption>
</figure>
@endif
@if(isset($event['brand']))<img class="event-brand detail-brand" src="{{ $event['brand']['image'] }}" alt="{{ __($event['brand']['alt']) }}" width="{{ $event['brand']['width'] }}" height="{{ $event['brand']['height'] }}">@endif
@if(!empty($event['lineup']))<section class="prose event-lineup" aria-labelledby="lineup-title"><h2 id="lineup-title">{{ __('Bestätigtes Line-up') }}</h2><ul>@foreach($event['lineup'] as $artist)<li>{{ $artist }}</li>@endforeach</ul></section>@endif
<div class="prose"><h2>{{ __('Über die Veranstaltung') }}</h2><p>{{ $event['description'] }}</p><p>{{ __('Hohenzollernring 89–93, 50672 Köln. Informationen zu Einlass, Tickets und kurzfristigen Änderungen findest du bei der verlinkten Veranstaltungsquelle.') }}</p><a class="button outline" href="{{ \App\Support\Language::url('/kontakt') }}">{{ __('Anfahrt zum Bollwerk') }}</a></div></div><aside class="source-card"><p class="eyebrow">{{ __('VERANSTALTUNGSINFOS') }}</p><h2>{{ __('Alle Details direkt') }}<br>{{ __('an der Quelle.') }}</h2><p>{{ $event['source']['name'] }}</p><a class="external-url" href="{{ $event['source']['url'] }}" rel="noreferrer">{{ $event['source']['url'] }}</a>@if(!empty($event['ticket_url']))<p><a class="external-url" href="{{ $event['ticket_url'] }}" rel="noreferrer">{{ $event['ticket_url'] }}</a></p>@endif
@if($event['url'] !== $event['source']['url'])<details><summary>{{ __('Eintrag im EventRadar') }}</summary><a class="external-url" href="{{ $event['url'] }}">{{ $event['url'] }}</a></details>@endif</aside></div>
@include('components.snapshot-note')
</article>
@endsection
