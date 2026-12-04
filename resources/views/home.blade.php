@extends('layout')
@section('content')
<section class="hero shell" aria-labelledby="hero-title">
    <div class="hero-copy"><p class="eyebrow">KÖLN · HOHENZOLLERNRING</p><h1 id="hero-title">DEINE NACHT.<br>DEIN <span>BOLLWERK.</span></h1><p class="hero-intro">Ein Ort für Musik, Begegnungen und Nächte, die bleiben. Willkommen im Bollwerk Köln.</p><div class="actions"><a class="button primary" href="/programm">Programm entdecken</a><a class="button outline" href="/club">Den Club kennenlernen</a><a class="button outline" href="#anfahrt">Fahrplan & Anfahrt</a></div><p class="hero-footnote">CLUBNÄCHTE · KULTUR · DEINE VERANSTALTUNG</p></div>
    <div class="hero-art" aria-hidden="true"><div class="art-lines"></div><span class="art-word">BOLL<br>WERK</span><span class="art-city">COLOGNE / NACHTKULTUR</span><div class="art-orbit"></div></div>
</section>
<div class="ticker" aria-hidden="true"><div>KÖLN. MUSIK. MENSCHEN. NÄCHTE. <span>BOLLWERK.</span> KÖLN. MUSIK. MENSCHEN. NÄCHTE. <span>BOLLWERK.</span></div></div>
<section class="section shell" aria-labelledby="next-title">
    <div class="section-heading"><div><p class="eyebrow">AUF DEM PROGRAMM</p><h2 id="next-title">Die nächsten Nächte.</h2></div><a class="text-link" href="/programm">Das ganze Programm</a></div>
    <div class="event-list">@forelse($events as $event) @include('components.event-row') @empty <p>Neue Termine folgen. Schau bald wieder vorbei.</p> @endforelse</div>
    @include('components.snapshot-note')
</section>
@include('components.arrival')
<section class="club-teaser shell"><div class="club-mark" aria-hidden="true"><span>MITTEN<br>IN KÖLN.<br><i>MITTEN<br>IM MOMENT.</i></span></div><div class="teaser-copy"><p class="eyebrow">DEIN ORT AM RING</p><h2>Viele Sounds.<br>Ein Bollwerk.</h2><p>Von elektronischen Nächten bis zu Partyformaten mit Musik aus mehreren Jahrzehnten: Unser Programm bringt unterschiedliche Sounds und Menschen zusammen.</p><p>Du findest uns am Hohenzollernring in der Kölner Innenstadt, in der Nähe des Friesenplatzes.</p><a class="button outline" href="/club">Mehr über den Club</a><a class="text-link video-link" href="/club#video">Video aus dem Bollwerk ansehen</a></div></section>
<section class="hire-teaser shell"><p class="eyebrow">RAUM FÜR DEINE IDEE</p><h2>Dein Anlass.<br>Unsere Location.</h2><div><p>Du planst eine eigene Veranstaltung? Lass uns über dein Format, deinen Wunschtermin und die Möglichkeiten im Bollwerk sprechen.</p><a class="button primary" href="/mieten">Club mieten</a></div></section>
@endsection
