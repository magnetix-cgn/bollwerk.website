<article class="event-row">
    @if(isset($event['artwork']))
    <a class="event-artwork" href="/programm/{{ $event['slug'] }}" aria-label="Veranstaltung ansehen: {{ $event['title'] }}"><img src="{{ $event['artwork']['thumbnail'] }}" alt="" width="{{ $event['artwork']['width'] }}" height="{{ $event['artwork']['height'] }}" loading="lazy" decoding="async"></a>
    @endif
    <div class="date-block"><span>{{ $event['start']->format('d') }}</span><span>{{ $event['month'] }} {{ $event['start']->format('Y') }}</span></div>
    <div class="event-summary"><p class="eyebrow">{{ $event['category'] }}</p>@if(isset($event['brand']))<img class="event-brand" src="{{ $event['brand']['image'] }}" alt="{{ $event['brand']['alt'] }}" width="{{ $event['brand']['width'] }}" height="{{ $event['brand']['height'] }}" loading="lazy">@endif<h3><a href="/programm/{{ $event['slug'] }}">{{ $event['title'] }}</a></h3><p>{{ $event['start']->locale('de')->translatedFormat('l') }} · {{ $event['time'] }} @if($event['status_label']) · <strong>{{ $event['status_label'] }}</strong> @endif</p></div>
    <a class="event-link" href="/programm/{{ $event['slug'] }}" aria-label="Details zu {{ $event['title'] }}">Details</a>
</article>
