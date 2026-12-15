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
verify(count($catalog->upcoming()) === 33, 'Expected 33 unique published venue events.');
verify($catalog->find('34')['time'] === 'Uhrzeit folgt', 'A date-only event must not claim midnight start.');
verify($catalog->find('1')['end']->format('d.m.Y H:i') === '12.12.2026 06:00', 'Overnight end must retain its next-day date.');
verify($catalog->find('1')['start']->timezoneName === 'Europe/Berlin', 'Display timezone must be Europe/Berlin.');
verify($catalog->find('232') === null, 'Duplicate PsyNight announcement must not become a second event.');
verify($catalog->find('700')['start']->format('d.m.Y H:i') === '16.12.2026 20:00', 'TECHNOLiEBE must retain the confirmed start.');
verify($catalog->find('700')['end']->format('d.m.Y H:i') === '17.12.2026 05:00', 'TECHNOLiEBE must end on the following day.');
verify($catalog->find('702')['end']->format('d.m.Y H:i') === '30.01.2027 05:00', 'Convergenz must end on the following day.');
verify($catalog->find('702')['lineup'] === ['D-L8', 'Le Broker', 'CREST', 'Rav3art'], 'Convergenz must retain the published partial line-up.');
verify($catalog->find('702')['artwork']['source_url'] === 'https://www.instagram.com/convergenz.cgn/p/Dgva0CVAoz2/', 'Convergenz artwork must retain its reviewed organizer provenance.');
require __DIR__.'/club-calendar.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
foreach (['/', '/programm', '/club', '/awareness', '/technik', '/brandschutz', '/mieten', '/kontakt', '/newsletter', '/impressum', '/datenschutz', '/up',
    ...array_map(fn ($event) => '/programm/'.$event['id'], $catalog->upcoming())] as $path) {
    $request = Request::create($path);
    $response = $kernel->handle($request);
    verify($response->getStatusCode() === 200, 'Route failed: '.$path);
    verify($response->headers->get('X-Robots-Tag') === 'noindex, nofollow, noarchive', 'Preview indexing header missing: '.$path);
    $kernel->terminate($request, $response);
}
$response = $kernel->handle(Request::create('/programm?suche=PsyNight'));
verify(substr_count($response->getContent(), 'class="event-row"') === 2, 'Search must return the two distinct PsyNight editions without duplicates.');
$response = $kernel->handle(Request::create('/programm?suche=%3Cscript%3Ealert%281%29%3C%2Fscript%3E'));
verify(!str_contains($response->getContent(), '<script>alert(1)</script>'), 'Search query must be escaped.');
verify(str_contains($response->headers->get('Content-Security-Policy'), "form-action 'self'"), 'Search submission must be permitted by CSP.');
$response = $kernel->handle(Request::create('/programm?ansicht=archiv'));
verify(str_contains($response->getContent(), 'Noch keine archivierten Termine'), 'Preview archive must not invent historical entries.');
$response = $kernel->handle(Request::create('/programm/999999'));
verify($response->getStatusCode() === 404, 'Unknown event must return 404.');

foreach (array_filter($catalog->upcoming(), fn ($event) => isset($event['artwork'])) as $event) {
    $artwork = $event['artwork'] ?? [];
    verify(isset($artwork['image'], $artwork['thumbnail'])
        && is_file(public_path(ltrim($artwork['image'], '/')))
        && is_file(public_path(ltrim($artwork['thumbnail'], '/'))), 'Missing local artwork: '.$event['id']);
}
$response = $kernel->handle(Request::create('/programm'));
verify(substr_count($response->getContent(), '<a class="event-artwork"') === 11, 'Programme must display all eleven reviewed artworks.');
$response = $kernel->handle(Request::create('/club'));
verify(str_contains($response->getContent(), 'controls playsinline preload="none"'), 'Video must require intentional playback.');
verify(str_contains($response->headers->get('Content-Security-Policy'), "media-src 'self' https://eventhacker.de;"), 'Video host must be explicitly permitted without a wildcard.');

$clip = config('club_video');
verify(preg_match('~^/assets/videos/[a-f0-9]{64}\.mp4$~', $clip['src']) === 1 && basename($clip['src'], '.mp4') === $clip['sha256'], 'Selected video URL must be content-addressed.');
verify(str_contains($response->getContent(), $clip['src']) && str_contains($response->getContent(), $clip['poster']), 'Club player must use the selected video and matching poster.');
verify(!str_contains($response->getContent(), '/weihnachtskalender/media/4/video'), 'Club player must not retain the previous film URL.');

$response = $kernel->handle(Request::create('/fahrplan/friesenplatz'));
verify($response->getStatusCode() === 200, 'Verified Friesenplatz frame must load.');
verify(str_contains($response->getContent(), '@L=900000030@'), 'Departure monitor must use verified Friesenplatz identity.');
verify(str_contains($response->getContent(), 'data-hfs-widget-sq-autorefresh="true"'), 'Provider must refresh current departures.');
verify(!str_contains($response->getContent(), 'data-hfs-widget-sq-date=') && !str_contains($response->getContent(), 'data-hfs-widget-sq-time='), 'Departure monitor must not pin a historic date or time.');
verify(str_contains($response->headers->get('Content-Security-Policy'), "frame-ancestors 'self'"), 'Monitor must permit only same-origin framing.');
verify($response->headers->get('Cache-Control') === 'no-store, private', 'Monitor response must not be cached as a timetable.');
foreach (['leaflet.js', 'leaflet.css', 'LICENSE'] as $asset) {
    verify(is_file(public_path('assets/vendor/leaflet/'.$asset)), 'Required map dependency missing: '.$asset);
}
$response = $kernel->handle(Request::create('/anfahrt/karte'));
verify($response->getStatusCode() === 200 && str_contains($response->getContent(), '/assets/arrival-map.js'), 'Local raster map must load.');
verify(str_contains($response->headers->get('Content-Security-Policy'), 'https://tile.openstreetmap.org'), 'Map tiles must use the exact approved host.');
foreach (['/', '/kontakt'] as $path) {
    $response = $kernel->handle(Request::create($path));
    $arrivalDocument = new DOMDocument();
    @$arrivalDocument->loadHTML('<?xml encoding="utf-8" ?>'.$response->getContent());
    $arrivalXPath = new DOMXPath($arrivalDocument);
    verify($arrivalXPath->query('//details[@data-departures and not(@open)]/summary')->length === 1, 'Departures must start collapsed: '.$path);
    verify($arrivalXPath->query('//iframe[contains(@src, "/fahrplan/friesenplatz") and not(ancestor::template)]')->length === 0, 'Departures must not load before activation: '.$path);
    verify($arrivalXPath->query('//details[@data-departures]/template/iframe[@src="/fahrplan/friesenplatz"]')->length === 1 && str_contains($response->getContent(), 'src="/anfahrt/karte"'), 'Arrival section missing: '.$path);
    verify(!str_contains($response->headers->get('Content-Security-Policy'), "'unsafe-inline'"), 'Main page must retain its restricted script policy.');
}
parse_str(parse_url(config('arrival.transit_route'), PHP_URL_QUERY), $route);
verify($route['destination'] === '50.9420093,6.9400245' && $route['travelmode'] === 'transit', 'Transit route must target the reviewed club coordinates.');
parse_str(parse_url(config('arrival.walking_route'), PHP_URL_QUERY), $route);
verify($route['origin'] === '50.940548,6.939951' && $route['travelmode'] === 'walking', 'Walking route must start at verified Friesenplatz.');

$response = $kernel->handle(Request::create('/technik'));
$technicalHtml = $response->getContent();
$technical = config('technical_inventory');
verify(array_map(fn ($section) => array_sum(array_column($section['items'], 'quantity')), $technical['sections']) === [23, 103, 15], 'Reviewed inventory totals must retain audio, lighting and network counts.');
verify(str_contains($technicalHtml, 'Genauer Modelltyp noch zu bestätigen.') && str_contains($technicalHtml, 'Hersteller noch zu bestätigen.'), 'Unresolved inventory data must remain explicit.');
$allowedFields = ['quantity', 'manufacturer', 'model', 'type', 'note'];
foreach ($technical['sections'] as $section) {
    foreach ($section['items'] as $item) {
        verify(array_diff(array_keys($item), $allowedFields) === [], 'Public technical snapshot must exclude private asset and network fields.');
    }
}
verify(preg_match('/EH-\d{6}|(?:\d{1,3}\.){3}\d{1,3}|asset_tag|serial_number|management_ip/', $technicalHtml) === 0, 'Public page must not expose inventory identifiers or operational addresses.');
foreach (['/club', '/mieten'] as $path) {
    $response = $kernel->handle(Request::create($path));
    $beforeFooter = explode('<footer', $response->getContent())[0];
    verify(str_contains($beforeFooter, '/technik'), 'Technical overview must be discoverable in page content: '.$path);
}

$response = $kernel->handle(Request::create('/brandschutz'));
$fireHtml = $response->getContent();
verify(preg_match('~href="/brandschutz"\s+aria-current="page"~', $fireHtml) === 1, 'Brandschutz must be a current main navigation entry.');
verify(str_contains($fireHtml, 'href="https://eventhacker.de/safety/brandschutzunterweisung-rechtliche-anforderungen"') && str_contains($fireHtml, 'href="https://htki.de/presentations/club-fire-safety/?browse=1#01"'), 'Brandschutz must link the exact verified article and presentation.');

$fixture = storage_path('framework/catalog-verification.json');
$snapshot = $catalog->snapshot();
$snapshot['events'][] = array_replace($snapshot['events'][0], ['id' => 999, 'venue' => 'Another Club']);
$snapshot['events'][0]['status'] = 'cancelled';
file_put_contents($fixture, json_encode($snapshot, JSON_THROW_ON_ERROR));
try {
    $testCatalog = new EventCatalog($fixture);
    verify(count($testCatalog->all()) === 33, 'Unrelated venues must not be imported.');
    verify($testCatalog->find('193')['status_label'] === 'Abgesagt', 'Cancellation must remain visible.');
    CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-12T05:30:00+01:00'));
    verify(!$testCatalog->find('1')['past'], 'An overnight event must remain current until its confirmed end.');
    CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-12T06:01:00+01:00'));
    verify($testCatalog->find('1')['past'], 'An ended event must move into the archive.');
} finally {
    unlink($fixture);
    CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-04T17:00:00+01:00'));
}
$response = $kernel->handle(Request::create('/'));
$heroHtml = $response->getContent();
$slides = config('hero_slides');
verify(array_column($slides, 'id') === ['impressions', 'drone', 'artwork'], 'Homepage slideshow must retain the selected media order.');
verify(substr_count($heroHtml, 'data-carousel-slide role=') === 3 && substr_count($heroHtml, 'controls playsinline preload="none"') === 2, 'Hero must include both user-controlled clips and the original artwork.');
verify(!str_contains($heroHtml, ' autoplay') && str_contains($heroHtml, 'data-carousel-prev') && str_contains($heroHtml, 'data-carousel-next'), 'Slideshow must provide manual previous/next controls without autoplay.');
verify($slides[0]['src'] === config('club_video.src') && $slides[0]['poster'] === config('club_video.poster'), 'Hero impressions clip must match the reviewed club player.');
verify($slides[1]['src'] === 'https://eventhacker.de/weihnachtskalender/media/4/video' && is_file(public_path(ltrim($slides[1]['poster'], '/'))), 'Drone clip and its local poster must use the reviewed source.');

require __DIR__.'/languages.php';
require __DIR__.'/seo.php';
require __DIR__.'/drinks.php';
require __DIR__.'/legal.php';
require __DIR__.'/awareness.php';
require __DIR__.'/contact.php';
require __DIR__.'/newsletter.php';
CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-13T12:00:00+01:00'));
verify(count($catalog->upcoming()) === 30, 'The refreshed programme must contain 30 future events on 13 December after the Dart Night withdrawal.');
verify($catalog->find('1')['past'] && !$catalog->find('psynight-vii')['past'], 'VI must be archived while VII is upcoming.');
verify($catalog->find('psynight-vii')['end'] === null && empty($catalog->find('psynight-vii')['lineup']), 'VII must not inherit the previous edition end or artists.');
$response = $kernel->handle(Request::create('/programm?suche=PsyNight'));
verify(substr_count($response->getContent(), 'class="event-row"') === 1 && str_contains($response->getContent(), '/programm/psynight-vii'), 'Current PsyNight search must show VII only.');
$response = $kernel->handle(Request::create('/programm?ansicht=archiv&suche=PsyNight'));
verify(substr_count($response->getContent(), 'class="event-row"') === 1 && str_contains($response->getContent(), '/programm/1'), 'Archived PsyNight search must preserve VI only.');
foreach (array_keys(\App\Support\Language::OPTIONS) as $locale) {
    $response = $kernel->handle(Request::create('/programm/psynight-vii?lang='.$locale));
    verify($response->getStatusCode() === 200 && str_contains($response->getContent(), 'https://tickethype.net/artsculturegermanyev/PSYNIGHTVII/'), 'VII detail and exact ticket destination must work in every language.');
    verify(!str_contains($response->getContent(), 'HEARTBEAT-A') && !str_contains($response->getContent(), '<summary>'.__('Eintrag im EventRadar').'</summary>'), 'VII must not claim old artists or an unassigned Radar record.');
}
CarbonImmutable::setTestNow();
echo $checks." verification checks passed.\n";
