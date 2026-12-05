<?php

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Middleware\StudioTranslations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

config(['studio_translations.cache_store' => 'array', 'studio_translations.enabled_in_console' => true]);
Http::preventStrayRequests();
Http::fake(['*' => Http::response(['project' => 'bollwerk', 'revision' => 1,
    'fields' => [['id' => 'test.heading', 'source' => 'Bollwerk Köln'],
        ['id' => 'draft.heading', 'source' => 'Erzähl uns, was du vorhast.', 'draft_only' => true]],
    'values' => ['test.heading' => ['de' => 'Studio Köln', 'ru' => 'Студия Кёльн'],
        'draft.heading' => ['pl' => 'Unpublished draft']],
])]);
$middleware = new StudioTranslations;
foreach (['de' => 'Studio Köln', 'ru' => 'Студия Кёльн', 'en' => 'Bollwerk Köln', 'pl' => 'Bollwerk Köln', 'nl' => 'Bollwerk Keulen'] as $locale => $expected) {
    app()->setLocale($locale);
    $middleware->handle(Request::create('/'), function () use ($expected) {
        if (__('Bollwerk Köln') !== $expected) {
            throw new RuntimeException('Locale override or fallback failed.');
        }
        return response('ok');
    });
}
app()->setLocale('pl');
$middleware->handle(Request::create('/'), function () {
    if (__('Erzähl uns, was du vorhast.') !== 'Opowiedz nam, co planujesz.') {
        throw new RuntimeException('Reviewed Polish fallback copy lost without a Studio override.');
    }
    return response('ok');
});
Http::assertSentCount(1);
Http::assertSent(fn ($request) => $request->url() === 'http://127.0.0.1:8046/api/translations?project=bollwerk&scope=website');
Cache::store('array')->forget('studio-translations.bollwerk.v1');
Http::fake(['*' => Http::response('unavailable', 503)]);
app()->setLocale('ru');
$middleware->handle(Request::create('/'), function () {
    if (__('Bollwerk Köln') !== 'Студия Кёльн') {
        throw new RuntimeException('Last-good text lost during outage.');
    }
    return response('ok');
});
echo "Studio translations: locale isolation, caching and outage fallback passed.\n";
