<?php

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Support\Narration;
use Illuminate\Http\Request;

function narrationCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$html = '<main id="content"><section data-narration><p>Player label</p></section><h1>Dein<br><span>Bollwerk</span></h1><p>Hallo <strong>Köln</strong>.</p><div class="date-block"><span>12</span><span>Dezember 2026</span></div><p><time>Freitag 23:00</time></p><div hidden><p>Hidden copy</p></div><div aria-hidden="true"><p>Decorative copy</p></div><nav><p>Navigation</p></nav><form><p>Search</p></form><iframe>Live departures</iframe><video>Video fallback</video><a class="external-url" href="https://example.invalid">https://example.invalid</a><ul><li>Eintrag <strong>eins</strong>.</li></ul></main>';
$text = Narration::text($html);
narrationCheck($text === "Dein Bollwerk.\n\nHallo Köln.\n\n12 Dezember 2026.\n\nFreitag 23:00.\n\nEintrag eins.", 'Extraction must keep dates and inline words, excluding live/hidden/control content and URLs.');
narrationCheck(Narration::text('<h1>Outside main</h1>') === '', 'Missing main must not synthesize page furniture.');

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$fixture = 'Narration routing fixture '.bin2hex(random_bytes(16));
$fixtureHash = hash('sha256', $fixture);
$audioDirectory = public_path('assets/audio');
$createdDirectory = !is_dir($audioDirectory);
if ($createdDirectory) {
    mkdir($audioDirectory, 0755, true);
}
$fixturePath = $audioDirectory.'/'.$fixtureHash.'.mp3';
file_put_contents($fixturePath, $fixture);
$paths = Narration::paths();
narrationCheck(in_array('/getraenke', $paths, true) && in_array('/programm?ansicht=archiv', $paths, true), 'The drinks menu and archive must be discovered.');
\Carbon\CarbonImmutable::setTestNow('2030-01-01');
foreach ((new \App\Services\EventCatalog)->all() as $event) {
    narrationCheck(in_array('/programm/'.$event['id'], Narration::paths(), true), 'Archived event detail routes must remain included.');
}
\Carbon\CarbonImmutable::setTestNow();
\Illuminate\Support\Facades\Route::get('/narration-test-future-page', fn () => response('<main id="content"><h1>Future page</h1><p>A new static page must automatically participate in narration.</p></main>'));
$paths = Narration::paths();
narrationCheck(in_array('/narration-test-future-page', $paths, true), 'Future static pages must be discovered without another page list.');
$pagesChecked = 0;
try {
    foreach (array_keys(App\Support\Language::OPTIONS) as $locale) {
        foreach ($paths as $path) {
            $request = fn (array $extra = []) => Request::create($path, 'GET', ['lang' => $locale] + $extra);
            $response = $kernel->handle($request());
            narrationCheck($response->getStatusCode() === 200, 'Discovered route must render: '.$path);
            if (!str_contains($response->getContent(), '<main id="content">')) {
                continue;
            }
            $source = Narration::text($response->getContent());
            narrationCheck(strlen($source) > 30, 'Every content page must have narration text.');
            $record = ['source_sha256' => hash('sha256', $source), 'src' => '/assets/audio/'.str_repeat('a', 64).'.mp3', 'sha256' => str_repeat('a', 64)];
            config(['narration.pages.'.$locale => [$path => $record]]);
            narrationCheck(Narration::recording($response->getContent(), $locale, $path) === null, 'Missing media must not produce a player.');
            $record['src'] = '/assets/audio/'.$fixtureHash.'.mp3';
            $record['sha256'] = $fixtureHash;
            config(['narration.pages.'.$locale => [$path => $record]]);
            $withPlayer = $kernel->handle($request());
            narrationCheck(substr_count($withPlayer->getContent(), 'data-narration aria-label=') === 1, 'Matching page/locale/archive/source must insert one player: '.$path);
            narrationCheck(Narration::text($withPlayer->getContent()) === $source, 'The player must not change its source hash.');
            $filtered = $kernel->handle($request(['suche' => 'filter']));
            narrationCheck(!str_contains($filtered->getContent(), 'data-narration aria-label='), 'Search responses must not inherit unfiltered narration.');
            $changed = str_replace('<main id="content">', '<main id="content"><p>Changed fact.</p>', $response->getContent());
            narrationCheck(Narration::recording($changed, $locale, $path) === null, 'Changed page copy must invalidate old audio.');
            config(['narration.pages.'.$locale => []]);
            $pagesChecked++;
        }
    }
} finally {
    unlink($fixturePath);
    if ($createdDirectory) {
        rmdir($audioDirectory);
    }
}
echo "Narration extraction, all-page discovery/archive coverage, future-page and source-matched players passed for ".$pagesChecked." page/locale combinations.\n";
