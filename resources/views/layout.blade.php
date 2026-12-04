<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <meta name="description" content="Bollwerk Köln: Clubkultur am Hohenzollernring. Entdecke das Programm, den Club und Möglichkeiten für deine Veranstaltung.">
    <meta name="theme-color" content="#101210">
    <title>@yield('title', 'Bollwerk Köln · Club & Kultur')</title>
    <link rel="icon" href="/assets/bollwerk-logo.webp" type="image/webp">
    <link rel="stylesheet" href="/assets/site.css?v={{ substr(hash_file('sha256', public_path('assets/site.css')), 0, 12) }}">
    <script src="/assets/site.js?v={{ substr(hash_file('sha256', public_path('assets/site.js')), 0, 12) }}" defer></script>
</head>
<body>
<a class="skip-link" href="#content">Zum Inhalt</a>
<div class="preview-notice">VORSCHAU <span>Die neue Bollwerk-Webseite entsteht. Inhalte und Gestaltung zur Ansicht.</span></div>
<header class="site-header shell">
    <a class="brand" href="/" aria-label="Bollwerk Köln – Startseite"><picture><source srcset="/assets/bollwerk-logo-white.webp" type="image/webp"><img src="/assets/bollwerk-logo-white.png" alt="Bollwerk Cologne" width="400" height="73"></picture></a>
    <button class="menu-toggle" aria-controls="navigation" aria-expanded="false" hidden>Menü <span aria-hidden="true">☰</span></button>
    <nav id="navigation" aria-label="Hauptnavigation">
        @foreach (['events' => ['Programm', '/programm'], 'club' => ['Der Club', '/club'], 'hire' => ['Club mieten', '/mieten'], 'contact' => ['Kontakt', '/kontakt'], 'fire-safety' => ['Brandschutz', '/brandschutz']] as $name => [$label, $href])
        <a href="{{ $href }}" @if(request()->routeIs($name, $name === 'events' ? 'event' : $name)) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>
</header>
<main id="content">@yield('content')</main>
<footer class="site-footer shell">
    <div class="footer-top"><div><picture><source srcset="/assets/bollwerk-logo-white.webp" type="image/webp"><img class="footer-logo" src="/assets/bollwerk-logo-white.png" alt="Bollwerk Cologne" width="400" height="73"></picture><p>Club & Kultur am Hohenzollernring.<br>Hohenzollernring 89–93 · 50672 Köln</p></div><a class="text-link" href="/programm">Deine nächste Nacht im Bollwerk</a></div>
    <div class="footer-bottom"><span>BOLLWERK KÖLN · WEBSEITEN-VORSCHAU</span><div><a class="footer-technical-link" href="{{ url('/technik') }}" aria-label="Technische Infrastruktur Bollwerk">{{ url('/technik') }}</a><a href="/impressum">Impressum</a><a href="/datenschutz">Datenschutz</a><a href="/kontakt">Kontakt & Anfahrt</a></div></div>
</footer>
</body>
</html>
