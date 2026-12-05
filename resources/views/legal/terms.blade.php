@extends('layout')
@section('content')
@php
    $document = json_decode(file_get_contents(resource_path('content/legal/terms.de.json')), true, 512, JSON_THROW_ON_ERROR);
    $replacements = [':club_name' => config('legal.club.name'), ':club_street' => config('legal.club.street'), ':club_city' => config('legal.club.city')];
@endphp
<section class="page-head shell" lang="de"><p class="eyebrow">BOLLWERK COLOGNE</p><h1>AGB</h1></section>
<article class="shell section narrow prose legal-document" lang="de">
    @include('legal.review-notice')
    <p class="notice">Redaktioneller Entwurf {{ $document['version'] }} · Stand: {{ $document['date'] }} · 16 Abschnitte. Die Abschnitte zur Streitbeilegung und Vertragssprache wurden redaktionell ergänzt. Die Regelung zur Verbraucherstreitbeilegung und die betrieblichen Abläufe bedürfen der Bestätigung durch den Betreiber.</p>
    <nav aria-label="Inhaltsverzeichnis"><ol>
        @foreach($document['sections'] as $section)<li><a href="#agb-{{ $section['number'] }}">{{ $section['title'] }}</a></li>@endforeach
    </ol></nav>
    @foreach($document['sections'] as $section)
    <section aria-labelledby="agb-{{ $section['number'] }}">
        <h2 id="agb-{{ $section['number'] }}">§ {{ $section['number'] }} – {{ $section['title'] }}</h2>
        {!! \Illuminate\Support\Str::markdown(strtr($section['body'], $replacements), ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}
    </section>
    @endforeach
</article>
@endsection
