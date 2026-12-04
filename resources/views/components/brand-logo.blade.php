<span class="brand-logo" data-brand-logo>
    <img @class(['footer-logo' => !$priority]) src="/assets/bollwerk-logo-white.png?v={{ substr(hash_file('sha256', public_path('assets/bollwerk-logo-white.png')), 0, 12) }}" alt="Bollwerk Cologne" width="400" height="73" @if($priority) fetchpriority="high" @endif>
    <span class="brand-logo-fallback" role="img" aria-label="Bollwerk Cologne" hidden>BOLLWERK <span>COLOGNE</span></span>
</span>
