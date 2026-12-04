<?php

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Services\EventCatalog;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

$checks = 0;
function verify(bool $condition, string $message): void
{
    global $checks;
    if (!$condition) {
        throw new RuntimeException($message);
    }
    $checks++;
}

CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-04T17:00:00+01:00'));
$catalog = new EventCatalog;
verify(count($catalog->upcoming()) === 7, 'Expected seven unique published venue events.');
verify($catalog->find('34')['time'] === 'Uhrzeit folgt', 'A date-only event must not claim midnight start.');
verify($catalog->find('1')['end']->format('d.m.Y H:i') === '12.12.2026 06:00', 'Overnight end must retain its next-day date.');
verify($catalog->find('1')['start']->timezoneName === 'Europe/Berlin', 'Display timezone must be Europe/Berlin.');
verify($catalog->find('232') === null, 'Duplicate PsyNight announcement must not become a second event.');

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
foreach (['/', '/programm', '/club', '/mieten', '/kontakt', '/impressum', '/datenschutz', '/up',
    ...array_map(fn ($event) => '/programm/'.$event['id'], $catalog->upcoming())] as $path) {
    $request = Request::create($path);
    $response = $kernel->handle($request);
    verify($response->getStatusCode() === 200, 'Route failed: '.$path);
    verify($response->headers->get('X-Robots-Tag') === 'noindex, nofollow, noarchive', 'Preview indexing header missing: '.$path);
    $kernel->terminate($request, $response);
}
$response = $kernel->handle(Request::create('/programm?suche=PsyNight'));
verify(substr_count($response->getContent(), 'class="event-row"') === 1, 'Search must return one deduplicated PsyNight event.');
$response = $kernel->handle(Request::create('/programm?suche=%3Cscript%3Ealert%281%29%3C%2Fscript%3E'));
verify(!str_contains($response->getContent(), '<script>alert(1)</script>'), 'Search query must be escaped.');
verify(str_contains($response->headers->get('Content-Security-Policy'), "form-action 'self'"), 'Search submission must be permitted by CSP.');
$response = $kernel->handle(Request::create('/programm?ansicht=archiv'));
verify(str_contains($response->getContent(), 'Noch keine archivierten Termine'), 'Preview archive must not invent historical entries.');
$response = $kernel->handle(Request::create('/programm/999999'));
verify($response->getStatusCode() === 404, 'Unknown event must return 404.');

foreach ($catalog->upcoming() as $event) {
    $artwork = $event['artwork'] ?? [];
    verify(isset($artwork['image'], $artwork['thumbnail'])
        && is_file(public_path(ltrim($artwork['image'], '/')))
        && is_file(public_path(ltrim($artwork['thumbnail'], '/'))), 'Missing local artwork: '.$event['id']);
}
$response = $kernel->handle(Request::create('/programm'));
verify(substr_count($response->getContent(), 'class="event-artwork"') === 7, 'Programme must display all seven reviewed artworks.');
$response = $kernel->handle(Request::create('/club'));
verify(str_contains($response->getContent(), 'controls playsinline preload="none"'), 'Video must require intentional playback.');
verify(str_contains($response->headers->get('Content-Security-Policy'), "media-src 'self' https://eventhacker.de;"), 'Video host must be explicitly permitted without a wildcard.');

$fixture = storage_path('framework/catalog-verification.json');
$snapshot = $catalog->snapshot();
$snapshot['events'][] = array_replace($snapshot['events'][0], ['id' => 999, 'venue' => 'Another Club']);
$snapshot['events'][0]['status'] = 'cancelled';
file_put_contents($fixture, json_encode($snapshot, JSON_THROW_ON_ERROR));
try {
    $testCatalog = new EventCatalog($fixture);
    verify(count($testCatalog->all()) === 7, 'Unrelated venues must not be imported.');
    verify($testCatalog->find('193')['status_label'] === 'Abgesagt', 'Cancellation must remain visible.');
    CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-12T05:30:00+01:00'));
    verify(!$testCatalog->find('1')['past'], 'An overnight event must remain current until its confirmed end.');
    CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-12T06:01:00+01:00'));
    verify($testCatalog->find('1')['past'], 'An ended event must move into the archive.');
} finally {
    unlink($fixture);
    CarbonImmutable::setTestNow();
}
echo $checks." verification checks passed.\n";
