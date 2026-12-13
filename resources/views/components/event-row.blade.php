<article class="event-row">
    @if(isset($event['artwork']))
    <a class="event-artwork" href="{{ \App\Support\Language::url('/programm/'.$event['slug']) }}" aria-label="{{ __('Veranstaltung ansehen: :title', ['title' => $event['title']]) }}"><img src="{{ $event['artwork']['thumbnail'] }}" alt="" width="{{ $event['artwork']['width'] }}" height="{{ $event['artwork']['height'] }}" loading="lazy" decoding="async"></a>
    @else
    <div class="event-artwork event-artwork-placeholder" aria-hidden="true"></div>
    @endif
    <div class="date-block"><span>{{ $event['start']->format('d') }}</span><span>{{ $event['month'] }} {{ $event['start']->format('Y') }}</span></div>
    <div class="event-summary"><p class="eyebrow">{{ $event['category'] }}</p>@if(isset($event['brand']))<img class="event-brand" src="{{ $event['brand']['image'] }}" alt="{{ __($event['brand']['alt']) }}" width="{{ $event['brand']['width'] }}" height="{{ $event['brand']['height'] }}" loading="lazy">@endif<h3><a href="{{ \App\Support\Language::url('/programm/'.$event['slug']) }}">{{ $event['title'] }}</a></h3><p>{{ __($event['start']->locale(\App\Support\Language::dateLocale())->translatedFormat('l')) }} · {{ $event['time'] }} @if($event['status_label']) · <strong>{{ $event['status_label'] }}</strong> @endif</p>@if(!empty($event['lineup']))<p class="event-lineup-summary">{{ __('Line-up: :artists', ['artists' => implode(', ', $event['lineup'])]) }}</p>@endif</div>
    <a class="event-link" href="{{ \App\Support\Language::url('/programm/'.$event['slug']) }}" aria-label="{{ __('Details zu :title', ['title' => $event['title']]) }}">{{ __('Details') }}</a>
</article>
