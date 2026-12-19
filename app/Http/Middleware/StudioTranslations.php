<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class StudioTranslations
{
    public function handle(Request $request, Closure $next)
    {
        if (app()->runningInConsole() && ! config('studio_translations.enabled_in_console', false)) {
            return $next($request);
        }
        $cache = Cache::store(config('studio_translations.cache_store', 'file'));
        $overrides = $cache->remember('studio-translations.bollwerk.v1', 10, function () use ($cache) {
            try {
                $response = Http::connectTimeout(0.2)->timeout(1)->withoutRedirecting()
                    ->get('http://127.0.0.1:8046/api/translations?project=bollwerk&scope=website');
                $data = strlen($response->body()) <= 1024 * 1024 ? $response->json() : null;
                if (! $response->successful() || ! is_array($data)
                    || ($data['project'] ?? null) !== 'bollwerk'
                    || ! is_array($data['fields'] ?? null) || ! is_array($data['values'] ?? null)) {
                    throw new \RuntimeException('Invalid Studio translation response.');
                }
                $texts = [];
                foreach ($data['fields'] as $field) {
                    $source = $field['source'] ?? null;
                    if (($field['draft_only'] ?? false) || ! is_string($source) || ! is_string($field['id'] ?? null)) {
                        continue;
                    }
                    foreach ($data['values'][$field['id']] ?? [] as $language => $text) {
                        if (isset(\App\Support\Language::OPTIONS[$language]) && is_string($text)
                            && trim($text) !== '' && mb_strlen($text) <= 4000) {
                            $texts[$language][$source] = $text;
                        }
                    }
                }
                $cache->put('studio-translations.bollwerk.last-good.v1', $texts, now()->addDays(30));

                return $texts;
            } catch (\Exception $error) {
                Log::warning('Studio translations unavailable; retaining previous Bollwerk copy.');

                return $cache->get('studio-translations.bollwerk.last-good.v1', []);
            }
        });
        $locale = app()->getLocale();
        $translator = app('translator');
        $original = $translator->getLoader()->load($locale, '*', '*');
        $translator->setLoaded(['*' => ['*' => [$locale => array_replace($original, $overrides[$locale] ?? [])]]]);

        return $next($request);
    }
}
