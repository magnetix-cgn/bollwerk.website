@php($slides = config('hero_slides'))
<section class="hero-carousel" data-carousel role="region" aria-roledescription="{{ __('Slideshow') }}" aria-label="{{ __('Einblicke ins Bollwerk') }}" tabindex="0">
    <p class="eyebrow">{{ __('Einblicke ins Bollwerk') }}</p>
    <div class="carousel-choices" data-carousel-controls aria-label="{{ __('Motiv auswählen') }}" hidden>
        @foreach($slides as $slide)
        <button type="button" data-carousel-select="{{ $loop->index }}" aria-controls="hero-slide-{{ $slide['id'] }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ __($slide['title']) }}</button>
        @endforeach
    </div>
    <div class="carousel-slides">
        @foreach($slides as $slide)
        <figure class="hero-slide" id="hero-slide-{{ $slide['id'] }}" data-carousel-slide role="group" aria-roledescription="{{ __('Folie') }}" aria-label="{{ __(':position von :total', ['position' => $loop->iteration, 'total' => count($slides)]) }}">
            @if($slide['type'] === 'video')
            <video controls playsinline preload="none" poster="{{ $slide['poster'] }}" aria-label="{{ __($slide['title']) }}"><source src="{{ $slide['src'] }}" type="video/mp4">{{ __('Dein Browser unterstützt dieses Video nicht.') }} <a href="{{ url($slide['src']) }}">{{ url($slide['src']) }}</a></video>
            @else
            <div class="hero-art" aria-hidden="true"><div class="art-lines"></div><span class="art-word">BOLL<br>WERK</span><span class="art-city">{{ __('COLOGNE / NACHTKULTUR') }}</span><div class="art-orbit"></div></div>
            @endif
            <figcaption>{{ __($slide['title']) }}@if($slide['id'] === 'impressions')<br>@include('components.media-credit', ['credit' => config('media_credits.club')])@elseif($slide['id'] === 'drone')<br>@include('components.media-credit', ['credit' => config('media_credits.drone')])@endif</figcaption>
        </figure>
        @endforeach
    </div>
    <div class="carousel-navigation" data-carousel-controls hidden>
        <button type="button" data-carousel-prev aria-label="{{ __('Vorheriges Motiv') }}"><span aria-hidden="true">←</span> {{ __('Zurück') }}</button>
        <output data-carousel-status aria-live="polite" aria-atomic="true" data-format="{{ __(':position von :total') }}">{{ __(':position von :total', ['position' => 1, 'total' => count($slides)]) }}</output>
        <button type="button" data-carousel-next aria-label="{{ __('Nächstes Motiv') }}">{{ __('Weiter') }} <span aria-hidden="true">→</span></button>
    </div>
</section>
