<?php

namespace App\Http\Middleware;

use App\Support\Narration;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PageNarration
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        if (!$response->isSuccessful() || !$request->routeIs('home', 'events', 'event', 'club', 'hire', 'contact', 'technical-infrastructure', 'fire-safety', 'imprint', 'privacy')
            || $request->hasAny(['suche', 'ansicht']) || !str_contains($response->headers->get('Content-Type', ''), 'text/html')) {
            return $response;
        }
        $html = $response->getContent();
        $recording = Narration::recording($html, app()->getLocale(), $request->getPathInfo());
        if ($recording) {
            $player = view('components.narration', ['recording' => $recording])->render();
            $response->setContent(str_replace('<main id="content">', '<main id="content">'.$player, $html));
        }
        return $response;
    }
}
