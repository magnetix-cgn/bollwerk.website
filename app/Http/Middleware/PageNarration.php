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
        $archive = $request->routeIs('events') && $request->query('ansicht') === 'archiv';
        if (!$response->isSuccessful() || $request->has('suche') || ($request->has('ansicht') && !$archive)
            || !str_contains($response->headers->get('Content-Type', ''), 'text/html')) {
            return $response;
        }
        $html = $response->getContent();
        $path = $request->getPathInfo().($archive ? '?ansicht=archiv' : '');
        $recording = Narration::recording($html, app()->getLocale(), $path);
        if ($recording) {
            $player = view('components.narration', ['recording' => $recording])->render();
            $response->setContent(str_replace('<main id="content">', '<main id="content">'.$player, $html));
        }
        return $response;
    }
}
