<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreviewHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $response->headers->set('X-Robots-Tag', $response->isSuccessful() ? \App\Support\Seo::robots($request) : 'noindex, nofollow, noarchive');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Content-Security-Policy', "default-src 'self'; img-src 'self'; style-src 'self'; script-src 'self'; font-src 'self'; media-src 'self' https://eventhacker.de; connect-src 'self'; frame-src 'self'; frame-ancestors 'none'; base-uri 'self'; form-action 'self'");
        if ($request->routeIs('departures')) {
            $response->headers->set('Referrer-Policy', 'no-referrer');
            $response->headers->set('Cache-Control', 'no-store');
            $response->headers->set('Content-Security-Policy', "default-src 'none'; script-src 'self' 'unsafe-inline' https://auskunft.kvb.koeln; style-src 'self' 'unsafe-inline' https://auskunft.kvb.koeln; img-src 'self' data: https://auskunft.kvb.koeln; font-src 'self' data: https://auskunft.kvb.koeln; connect-src https://auskunft.kvb.koeln; frame-src 'none'; frame-ancestors 'self'; base-uri 'none'; form-action https://auskunft.kvb.koeln");
        }
        if ($request->routeIs('arrival-map')) {
            $response->headers->set('Content-Security-Policy', "default-src 'none'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data: https://tile.openstreetmap.org; frame-ancestors 'self'; base-uri 'none'; form-action 'none'");
        }
        if ($request->attributes->has('seo_json_hash') && $request->routeIs('home', 'events', 'event', 'club', 'drinks', 'awareness', 'hire', 'newsletter', 'newsletter.submit', 'contact', 'contact.submit', 'technical-infrastructure', 'fire-safety', 'imprint', 'privacy', 'terms')) {
            $policy = $response->headers->get('Content-Security-Policy');
            $response->headers->set('Content-Security-Policy', str_replace("script-src 'self'", "script-src 'self' 'sha256-".$request->attributes->get('seo_json_hash')."'", $policy));
        }
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        if ($response->getStatusCode() === 404) {
            $policy = $response->headers->get('Content-Security-Policy');
            $response->headers->set('Content-Security-Policy', str_replace("img-src 'self'", "img-src 'self' https://eventhacker.de", $policy));
        }
        return $response;
    }
}
