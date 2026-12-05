@php($seo = \App\Support\Seo::forPage(request(), $event ?? null, $events ?? []))
<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="{{ $seo['robots'] }}">
    <meta name="description" content="{{ $seo['description'] }}">
    <meta name="theme-color" content="#101210">
    <title>{{ $seo['title'] }}</title>
    <link rel="canonical" href="{{ $seo['canonical'] }}">
    @foreach($seo['alternates'] as $locale => $href)<link rel="alternate" hreflang="{{ $locale }}" href="{{ $href }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ $seo['alternates']['de'] }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ __('Bollwerk Köln') }}">
    <meta property="og:title" content="{{ $seo['title'] }}">
    <meta property="og:description" content="{{ $seo['description'] }}">
    <meta property="og:url" content="{{ $seo['canonical'] }}">
    <meta property="og:image" content="{{ $seo['image'] }}">
    <meta property="og:image:alt" content="{{ $seo['imageAlt'] }}">
    <meta property="og:locale" content="{{ ['de' => 'de_DE', 'en' => 'en_GB', 'ru' => 'ru_RU', 'es' => 'es_ES', 'nl' => 'nl_NL', 'pl' => 'pl_PL', 'ksh' => 'de_DE'][app()->getLocale()] }}">
    @foreach(array_diff(['de_DE', 'en_GB', 'ru_RU', 'es_ES', 'nl_NL', 'pl_PL'], [['de' => 'de_DE', 'en' => 'en_GB', 'ru' => 'ru_RU', 'es' => 'es_ES', 'nl' => 'nl_NL', 'pl' => 'pl_PL', 'ksh' => 'de_DE'][app()->getLocale()]]) as $socialLocale)<meta property="og:locale:alternate" content="{{ $socialLocale }}">
    @endforeach
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seo['title'] }}">
    <meta name="twitter:description" content="{{ $seo['description'] }}">
    <meta name="twitter:image" content="{{ $seo['image'] }}">
    <meta name="twitter:image:alt" content="{{ $seo['imageAlt'] }}">
    <script type="application/ld+json">{!! $seo['json'] !!}</script>
    <link rel="icon" href="/assets/bollwerk-logo.webp" type="image/webp">
    <link rel="stylesheet" href="/assets/site.css?v={{ substr(hash_file('sha256', public_path('assets/site.css')), 0, 12) }}">
    <script src="/assets/site.js?v={{ substr(hash_file('sha256', public_path('assets/site.js')), 0, 12) }}" defer></script>
</head>
<body>
<a class="skip-link" href="#content">{{ __('Zum Inhalt') }}</a>
<div class="preview-notice">{{ __('VORSCHAU') }} <span>{{ __('Die neue Bollwerk-Webseite entsteht. Inhalte und Gestaltung zur Ansicht.') }}</span></div>
<div class="language-bar shell"><form class="language-selector" method="get" action="{{ request()->url() }}" aria-label="{{ __('Sprache wählen') }}">
    @foreach(request()->only(['suche', 'ansicht']) as $key => $value)
    @if(is_string($value))<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endif
    @endforeach
    <label for="language">{{ __('Sprache') }}</label>
    <select id="language" name="lang" autocomplete="off">
        @foreach(\App\Support\Language::OPTIONS as $code => $name)<option value="{{ $code }}" lang="{{ $code }}" @selected(app()->getLocale() === $code)>{{ $name }}</option>@endforeach
    </select><button type="submit">{{ __('Ändern') }}</button>
</form></div>
<header class="site-header shell">
    <a class="brand" href="{{ \App\Support\Language::url('/') }}" aria-label="{{ __('Bollwerk Köln – Startseite') }}">@include('components.brand-logo', ['priority' => true])</a>
    <button class="menu-toggle" aria-controls="navigation" aria-expanded="false" hidden>{{ __('Menü') }} <span aria-hidden="true">☰</span></button>
    <nav id="navigation" aria-label="{{ __('Hauptnavigation') }}">
        @foreach (['events' => ['Programm', '/programm'], 'club' => ['Der Club', '/club'], 'drinks' => ['Getränke', '/getraenke'], 'awareness' => ['Awareness', '/awareness'], 'hire' => ['Club mieten', '/mieten'], 'contact' => ['Kontakt', '/kontakt'], 'fire-safety' => ['Brandschutz', '/brandschutz']] as $name => [$label, $href])
        <a href="{{ \App\Support\Language::url($href) }}" @if(request()->routeIs($name, $name === 'events' ? 'event' : $name)) aria-current="page" @endif>{{ __($label) }}</a>
        @endforeach
    </nav>
</header>
<main id="content">@yield('content')</main>
<footer class="site-footer shell">
    <div class="footer-top"><div>@include('components.brand-logo', ['priority' => false])<p>{{ __('Club & Kultur am Hohenzollernring.') }}<br>Hohenzollernring 89–93 · 50672 {{ __('Köln') }}</p></div><a class="text-link" href="{{ \App\Support\Language::url('/programm') }}">{{ __('Deine nächste Nacht im Bollwerk') }}</a></div>
    <div class="footer-bottom"><span>{{ __('BOLLWERK KÖLN · WEBSEITEN-VORSCHAU') }}</span><div><a class="footer-technical-link" href="{{ url(\App\Support\Language::url('/technik')) }}" aria-label="{{ __('Technische Infrastruktur Bollwerk') }}">{{ url(\App\Support\Language::url('/technik')) }}</a><a href="{{ \App\Support\Language::url('/awareness') }}">{{ __('Awareness') }}</a><a href="{{ \App\Support\Language::url('/impressum') }}">{{ __('Impressum') }}</a><a href="{{ \App\Support\Language::url('/agb') }}">AGB</a><a href="{{ \App\Support\Language::url('/datenschutz') }}">{{ __('Datenschutz') }}</a><a href="{{ \App\Support\Language::url('/kontakt') }}">{{ __('Kontakt & Anfahrt') }}</a></div></div>
</footer>
</body>
</html>
