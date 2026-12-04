<article class="event-row">
    <div class="date-block"><span>{{ $event['start']->format('d') }}</span><span>{{ $event['month'] }} {{ $event['start']->format('Y') }}</span></div>
    <div class="event-summary"><p class="eyebrow">{{ $event['category'] }}</p><h3><a href="/programm/{{ $event['slug'] }}">{{ $event['title'] }}</a></h3><p>{{ $event['start']->locale('de')->translatedFormat('l') }} · {{ $event['time'] }} @if($event['status_label']) · <strong>{{ $event['status_label'] }}</strong> @endif</p></div>
    <a class="event-link" href="/programm/{{ $event['slug'] }}" aria-label="Details zu {{ $event['title'] }}">Details</a>
</article>
