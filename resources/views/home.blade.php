@extends('layout')
@section('content')
<section class="hero shell" aria-labelledby="hero-title">
    @include('components.hero-carousel')
    <div class="hero-copy"><p class="eyebrow">{{ __('KÖLN · HOHENZOLLERNRING') }}</p><h1 id="hero-title">{{ __('DEINE NACHT.') }}<br>{{ __('DEIN') }} <span class="club-name">BOLLWERK.</span></h1><p class="hero-intro">{{ __('Ein Ort für Musik, Begegnungen und Nächte, die bleiben. Willkommen im Bollwerk Köln.') }}</p><div class="actions"><a class="button primary" href="{{ \App\Support\Language::url('/programm') }}">{{ __('Programm entdecken') }}</a><a class="button outline" href="{{ \App\Support\Language::url('/club') }}">{{ __('Den Club kennenlernen') }}</a><a class="button outline" href="#anfahrt">{{ __('Fahrplan & Anfahrt') }}</a></div><p class="hero-footnote">{{ __('CLUBNÄCHTE · KULTUR · DEINE VERANSTALTUNG') }}</p></div>

</section>
<div class="ticker" aria-hidden="true"><div>{{ __('KÖLN. MUSIK. MENSCHEN. NÄCHTE.') }} <span class="club-name">BOLLWERK.</span> {{ __('KÖLN. MUSIK. MENSCHEN. NÄCHTE.') }} <span class="club-name">BOLLWERK.</span></div></div>
<section class="section shell" aria-labelledby="next-title">
    <div class="section-heading"><div><p class="eyebrow">{{ __('AUF DEM PROGRAMM') }}</p><h2 id="next-title">{{ __('Die nächsten Nächte.') }}</h2></div><a class="text-link" href="{{ \App\Support\Language::url('/programm') }}">{{ __('Das ganze Programm') }}</a></div>
    <div class="event-list">@forelse($events as $event) @include('components.event-row') @empty <p>{{ __('Neue Termine folgen. Schau bald wieder vorbei.') }}</p> @endforelse</div>
    @include('components.snapshot-note')
</section>
@include('components.arrival')
<section class="club-teaser shell"><div class="club-mark" aria-hidden="true"><span>{{ __('MITTEN') }}<br>{{ __('IN KÖLN.') }}<br><i>{{ __('MITTEN') }}<br>{{ __('IM MOMENT.') }}</i></span></div><div class="teaser-copy"><p class="eyebrow">{{ __('DEIN ORT AM RING') }}</p><h2>{{ __('Viele Sounds.') }}<br>{{ __('Ein Bollwerk.') }}</h2><p>{{ __('Von elektronischen Nächten bis zu Partyformaten mit Musik aus mehreren Jahrzehnten: Unser Programm bringt unterschiedliche Sounds und Menschen zusammen.') }}</p><p>{{ __('Du findest uns am Hohenzollernring in der Kölner Innenstadt, in der Nähe des Friesenplatzes.') }}</p><a class="button outline" href="{{ \App\Support\Language::url('/club') }}">{{ __('Mehr über den Club') }}</a><a class="text-link video-link" href="{{ \App\Support\Language::url('/club#video') }}">{{ __('Video aus dem Bollwerk ansehen') }}</a></div></section>
<section class="hire-teaser shell"><p class="eyebrow">{{ __('RAUM FÜR DEINE IDEE') }}</p><h2>{{ __('Dein Anlass.') }}<br>{{ __('Unsere Location.') }}</h2><div><p>{{ __('Du planst eine eigene Veranstaltung? Lass uns über dein Format, deinen Wunschtermin und die Möglichkeiten im Bollwerk sprechen.') }}</p><a class="button primary" href="{{ \App\Support\Language::url('/mieten') }}">{{ __('Club mieten') }}</a></div></section>
<section class="shell section newsletter-callout" lang="de"><div><p class="eyebrow">BOLLWERK NEWSLETTER</p><h2>Deine nächste Nacht.<br>Direkt im Postfach.</h2><p>Infos zur Newsletter-Anmeldung und zu Neuigkeiten aus dem Club.</p></div><a class="button outline" href="{{ url(\App\Support\Language::url('/newsletter')) }}">{{ url(\App\Support\Language::url('/newsletter')) }}</a></section>
@endsection
