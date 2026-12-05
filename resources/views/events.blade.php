@extends('layout')
@section('title', __('Programm · Bollwerk Köln'))
@section('content')
<section class="page-head shell"><p class="eyebrow">{{ __('BOLLWERK KÖLN') }}</p><h1>{{ __('DEINE NÄCHSTE') }}<br><span>{{ __('NACHT.') }}</span></h1><p>{{ __('Entdecke, was im Bollwerk ansteht. Alle Zeiten gelten für Köln.') }}</p></section>
<section class="shell program-section" aria-label="{{ __('Veranstaltungsprogramm') }}">
    <div class="program-tools"><nav class="tabs" aria-label="{{ __('Programmzeitraum') }}"><a href="{{ \App\Support\Language::url('/programm') }}" @unless($archive) aria-current="page" @endunless>{{ __('Demnächst') }}</a><a href="{{ \App\Support\Language::url('/programm?ansicht=archiv') }}" @if($archive) aria-current="page" @endif>{{ __('Archiv') }}</a></nav><form class="search" method="get" action="/programm"><input type="hidden" name="lang" value="{{ app()->getLocale() }}"><label for="search">{{ __('Programm durchsuchen') }}</label>@if($archive)<input type="hidden" name="ansicht" value="archiv">@endif<input id="search" name="suche" value="{{ $query }}" placeholder="{{ __('Name oder Musikrichtung') }}" maxlength="100"><button type="submit">{{ __('Suchen') }}</button></form></div>
    <p class="results">{{ __('Veranstaltungen: :count', ['count' => count($events)]) }} @if($query !== ''){{ __('für „:query“', ['query' => $query]) }}@endif</p>
    <div class="event-list">@forelse($events as $event) @include('components.event-row') @empty <div class="empty-state"><h2>{{ $archive ? __('Noch keine archivierten Termine.') : __('Hier ist gerade kein passender Termin.') }}</h2><p>{{ $archive ? __('Die Vorschau enthält aktuell nur die übernommenen kommenden Veranstaltungen.') : __('Versuche einen anderen Suchbegriff oder schau später wieder vorbei.') }}</p><a class="button outline" href="{{ \App\Support\Language::url('/programm') }}">{{ __('Aktuelles Programm') }}</a></div> @endforelse</div>
    @include('components.snapshot-note')
</section>
@endsection
