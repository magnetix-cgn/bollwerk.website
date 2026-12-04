@extends('layout')
@section('title', 'Programm · Bollwerk Köln')
@section('content')
<section class="page-head shell"><p class="eyebrow">BOLLWERK KÖLN</p><h1>DEINE NÄCHSTE<br><span>NACHT.</span></h1><p>Entdecke, was im Bollwerk ansteht. Alle Zeiten gelten für Köln.</p></section>
<section class="shell program-section" aria-label="Veranstaltungsprogramm">
    <div class="program-tools"><nav class="tabs" aria-label="Programmzeitraum"><a href="/programm" @unless($archive) aria-current="page" @endunless>Demnächst</a><a href="/programm?ansicht=archiv" @if($archive) aria-current="page" @endif>Archiv</a></nav><form class="search" method="get" action="/programm"><label for="search">Programm durchsuchen</label>@if($archive)<input type="hidden" name="ansicht" value="archiv">@endif<input id="search" name="suche" value="{{ $query }}" placeholder="Name oder Musikrichtung" maxlength="100"><button type="submit">Suchen</button></form></div>
    <p class="results">{{ count($events) }} {{ count($events) === 1 ? 'Veranstaltung' : 'Veranstaltungen' }}{{ $query !== '' ? ' für „'.$query.'“' : '' }}</p>
    <div class="event-list">@forelse($events as $event) @include('components.event-row') @empty <div class="empty-state"><h2>{{ $archive ? 'Noch keine archivierten Termine.' : 'Hier ist gerade kein passender Termin.' }}</h2><p>{{ $archive ? 'Die Vorschau enthält aktuell nur die übernommenen kommenden Veranstaltungen.' : 'Versuche einen anderen Suchbegriff oder schau später wieder vorbei.' }}</p><a class="button outline" href="/programm">Aktuelles Programm</a></div> @endforelse</div>
    @include('components.snapshot-note')
</section>
@endsection
