@php
    $isEnglish = app()->getLocale() === 'en';
    $languageQuery = app()->getLocale() === 'de' ? '' : '?lang='.app()->getLocale();
    $homeUrl = \App\Support\Language::url('/');
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, follow">
    <title>404 | Bollwerk Köln</title>
    <link rel="icon" href="/assets/bollwerk-logo.webp" type="image/webp">
    <link rel="stylesheet" href="/assets/error-404.css?v={{ substr(hash_file('sha256', public_path('assets/error-404.css')), 0, 12) }}">
    <script src="/assets/error-404.js?v={{ substr(hash_file('sha256', public_path('assets/error-404.js')), 0, 12) }}" defer></script>
</head>
<body>
<div class="error-shell" data-error-page>
    <header class="shell">
        <a class="brand" href="{{ $homeUrl }}" aria-label="{{ __('Bollwerk Köln – Startseite') }}"><img class="brand-mark" src="/assets/bollwerk-logo-white.png" alt="Bollwerk Köln" width="400" height="73"></a>
        <nav aria-label="{{ __('Hauptnavigation') }}">
            <a href="{{ \App\Support\Language::url('/programm') }}">{{ __('Programm') }}</a>
            <a href="{{ \App\Support\Language::url('/kontakt') }}">{{ __('Kontakt') }}</a>
        </nav>
    </header>

    <main>
        <div class="shell">
            <section class="error-grid" aria-labelledby="page-title">
                <div class="code-panel" aria-hidden="true">
                    <img class="stage-image" src="https://eventhacker.de/media/eventhacker/404-stage-offline.png" alt="">
                    <div class="raster"></div>
                    <div class="signal-field">
                        <span class="signal-track"></span>
                        <span class="signal-track"></span>
                        <span class="signal-track"></span>
                        <span class="signal-track"></span>
                        <span class="signal-node"></span>
                        <span class="signal-node"></span>
                        <span class="signal-node"></span>
                        <span class="signal-node"></span>
                        <span class="trace-column"></span>
                        <span class="trace-column"></span>
                        <span class="trace-column"></span>
                    </div>
                    <p class="error-code" data-code="404">404</p>
                    <div class="signal-line"></div>
                </div>

                <div class="copy">
                    <div class="status-line">ERR_ROUTE_NOT_FOUND // NODE 404</div>
                    <h1 id="page-title">{{ $isEnglish ? 'This stage is currently offline.' : 'Diese Stage ist gerade offline.' }}</h1>
                    <p class="lead">{{ $isEnglish ? 'This link leads backstage, but there is no show here today. Let us take you back to the stage.' : 'Der Link führt ins digitale Backstage – aber hier läuft heute keine Show. Wir bringen dich zurück zur Bühne.' }}</p>
                    <div class="actions" aria-label="404 actions">
                        <a class="button primary" href="{{ $homeUrl }}">{{ __('Zur Startseite') }}</a>
                        <button class="button" type="button" data-back-button data-home-url="{{ $homeUrl }}">{{ $isEnglish ? 'Back' : 'Zurück' }}</button>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <footer>
        <div class="shell footer-row">
            <span>Bollwerk Köln</span>
            <div class="footer-links" aria-label="Legal">
                <a href="/impressum{{ $languageQuery }}">Impressum</a>
                <a href="/datenschutz{{ $languageQuery }}">Datenschutz</a>
                <a href="/agb{{ $languageQuery }}">AGB</a>
            </div>
        </div>
    </footer>
</div>

</body>
</html>
