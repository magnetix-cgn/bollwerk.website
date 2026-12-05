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
try {
foreach (array_keys(App\Support\Language::OPTIONS) as $locale) {
    $response = $kernel->handle(Request::create('/club?lang='.$locale));
    narrationCheck($response->getStatusCode() === 200, 'Localized source must render.');
    $source = Narration::text($response->getContent());
    narrationCheck(strlen($source) > 200 && !str_contains($source, 'https://'), 'Page narration must include content without reading raw links.');
    $record = ['source_sha256' => hash('sha256', $source), 'src' => '/assets/audio/'.str_repeat('a', 64).'.mp3', 'sha256' => str_repeat('a', 64)];
    config(['narration.pages.'.$locale => ['/club' => $record]]);
    narrationCheck(Narration::recording($response->getContent(), $locale, '/club') === null, 'Missing media must never produce a working-player claim.');
    $record['src'] = '/assets/audio/'.$fixtureHash.'.mp3';
    $record['sha256'] = $fixtureHash;
    config(['narration.pages.'.$locale => ['/club' => $record]]);
    $withPlayer = $kernel->handle(Request::create('/club?lang='.$locale));
    narrationCheck(substr_count($withPlayer->getContent(), 'data-narration aria-label=') === 1, 'Matching locale/source/media must insert exactly one player.');
    narrationCheck(Narration::text($withPlayer->getContent()) === $source, 'The player must not change its own source hash.');
    $filtered = $kernel->handle(Request::create('/club?lang='.$locale.'&suche=filter'));
    narrationCheck(!str_contains($filtered->getContent(), 'data-narration aria-label='), 'Filtered responses must not inherit unfiltered narration.');
    $changed = str_replace('<main id="content">', '<main id="content"><p>Changed fact.</p>', $response->getContent());
    narrationCheck(Narration::recording($changed, $locale, '/club') === null, 'Changed page copy must invalidate old audio.');
    config(['narration.pages.'.$locale => []]);
}
} finally {
    unlink($fixturePath);
    if ($createdDirectory) {
        rmdir($audioDirectory);
    }
}
echo "Narration extraction, six-language source matching/player insertion, filtered-content, missing-media and changed-source checks passed.\n";
