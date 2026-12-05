<section class="page-narration shell" data-narration aria-label="{{ __('Seite vorlesen') }}">
    <button class="narration-toggle" type="button" data-narration-toggle aria-controls="page-narration-audio" aria-pressed="false" data-play-label="{{ __('Seite vorlesen') }}" data-pause-label="{{ __('Vorlesen pausieren') }}" hidden>
        <svg viewBox="0 0 24 24" aria-hidden="true" fill="currentColor"><path d="M6.6 10.8a15.7 15.7 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.2 11.4 11.4 0 0 0 3.6.6 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1 11.4 11.4 0 0 0 .6 3.6 1 1 0 0 1-.2 1z"/></svg>
        <span data-narration-label>{{ __('Seite vorlesen') }}</span>
    </button>
    <div class="narration-controls">
        <audio id="page-narration-audio" controls preload="none" src="{{ $recording['src'] }}" aria-label="{{ __('Seite vorlesen') }}"></audio>
        <button type="button" class="narration-stop" data-narration-stop hidden>{{ __('Vorlesen stoppen') }}</button>
    </div>
    <p class="narration-credit">{{ __('KI-generierte Stimme von Gaby. Der Seiteninhalt wird vorgelesen; Live-Abfahrten sind nicht enthalten.') }}</p>
    <p class="narration-status" role="status" aria-live="polite" data-narration-status data-error="{{ __('Die Aufnahme konnte nicht geladen werden. Bitte versuche es erneut.') }}"></p>
    <a class="narration-download" href="{{ url($recording['src']) }}" download>{{ url($recording['src']) }}</a>
</section>
