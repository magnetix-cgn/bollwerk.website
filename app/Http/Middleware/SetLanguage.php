<?php

namespace App\Http\Middleware;

use App\Support\Language;
use Closure;
use Illuminate\Http\Request;

class SetLanguage
{
    public function handle(Request $request, Closure $next)
    {
        $requested = $request->query('lang', 'de');
        app()->setLocale(is_string($requested) && isset(Language::OPTIONS[$requested]) ? $requested : 'de');
        $response = $next($request);
        $response->headers->set('Content-Language', app()->getLocale());
        return $response;
    }
}
