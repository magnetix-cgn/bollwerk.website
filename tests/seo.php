<?php

use App\Support\Language;
use App\Support\Seo;
use Illuminate\Http\Request;

function seoDocument(string $html): array
{
    $document = new DOMDocument;
    libxml_use_internal_errors(true);
    $document->loadHTML('<?xml encoding="UTF-8">'.$html);
    libxml_clear_errors();
    $xpath = new DOMXPath($document);
    $json = $xpath->query('//script[@type="application/ld+json"]');
    verify($json->length === 1, 'Each content page needs exactly one valid JSON-LD graph.');
    return [$xpath, json_decode($json->item(0)->textContent, true, flags: JSON_THROW_ON_ERROR), $json->item(0)->textContent];
}

$staticPaths = ['/', '/programm', '/club', '/awareness', '/getraenke', '/mieten', '/kontakt', '/technik', '/brandschutz', '/impressum', '/datenschutz'];
foreach (array_keys(Language::OPTIONS) as $locale) {
    $titles = [];
    foreach ([...$staticPaths, ...array_map(fn ($e) => '/programm/'.$e['id'], $catalog->all())] as $path) {
        $response = $kernel->handle(Request::create($path.'?lang='.$locale));
        [$xpath, $schema, $json] = seoDocument($response->getContent());
        $canonical = Seo::url($path, $locale);
        verify($xpath->query('//link[@rel="canonical"]')->length === 1 && $xpath->evaluate('string(//link[@rel="canonical"]/@href)') === $canonical, 'Canonical must belong to this exact edition: '.$path.' '.$locale);
        verify($xpath->query('//link[@rel="alternate"]')->length === count(Language::OPTIONS) + 1, 'All editions and x-default must be linked.');
        foreach (array_keys(Language::OPTIONS) as $alternate) {
            verify($xpath->evaluate('string(//link[@hreflang="'.$alternate.'"]/@href)') === Seo::url($path, $alternate), 'Language alternates must be reciprocal and equivalent.');
        }
        $title = $xpath->evaluate('string(//title)');
        $description = $xpath->evaluate('string(//meta[@name="description"]/@content)');
        verify($title !== '' && !in_array($title, $titles, true), 'Page titles must be distinct within each edition.');
        $titles[] = $title;
        verify($description !== '' && mb_strlen($description) <= 203, 'Descriptions must be populated and bounded.');
        verify($xpath->evaluate('string(//meta[@property="og:title"]/@content)') === $title && $xpath->evaluate('string(//meta[@name="twitter:description"]/@content)') === $description, 'Social metadata must match localized page metadata.');
        verify($xpath->evaluate('string(//meta[@property="og:url"]/@content)') === $canonical && str_starts_with($xpath->evaluate('string(//meta[@property="og:image"]/@content)'), 'https://bollwerk.eventhacker.de/assets/'), 'Sharing URLs and images must be absolute and owned.');
        verify(str_contains($response->headers->get('Content-Security-Policy'), "'sha256-".base64_encode(hash('sha256', $json, true))."'") && !str_contains($response->headers->get('Content-Security-Policy'), 'unsafe-inline'), 'Only the exact server-generated JSON-LD may be permitted inline.');
        verify($schema['@graph'][1]['inLanguage'] === $locale, 'Page schema must describe the actual content language.');
        verify($xpath->evaluate('string(//meta[@name="robots"]/@content)') === $response->headers->get('X-Robots-Tag'), 'HTML and HTTP indexing policy must agree.');
        $eventsInGraph = array_values(array_filter($schema['@graph'], fn ($node) => $node['@type'] === 'MusicEvent'));
        if (preg_match('~^/programm/(\d+|psynight-vii|club-calendar-\d{4}-\d{2}-\d{2})$~', $path, $match)) {
            $event = $catalog->find($match[1]);
            verify(count($eventsInGraph) === 1, 'A detail page must expose its exact event.');
            $item = $eventsInGraph[0];
            $expectedDate = $event['date_precision'] === 'time' ? $event['start']->toIso8601String() : $event['start']->format('Y-m-d');
            verify($item['startDate'] === $expectedDate, 'Unknown opening times must remain date-only.');
            verify(isset($item['endDate']) === (bool) $event['end'], 'Unknown end dates must be omitted.');
            if (isset($event['artwork'])) {
                verify($item['image'][0] === config('seo.base_url').$event['artwork']['image'], 'The original event poster must be used.');
            } else {
                verify(!isset($item['image']), 'An event without reviewed artwork must not claim a poster.');
            }
            verify(array_intersect_key($item, array_flip(['offers', 'organizer', 'performer'])) === [], 'Unverified prices, operators and performer entity types must not be invented.');
            foreach ($event['lineup'] ?? [] as $artist) {
                verify(str_contains($item['description'], $artist) && str_contains($response->getContent(), htmlspecialchars($artist, ENT_QUOTES, 'UTF-8')), 'Reviewed artists must be visible and included in structured content.');
            }
        } else {
            verify($eventsInGraph === [], 'Programme loops must not leak the last event into page metadata.');
        }
    }
}
$response = $kernel->handle(Request::create('/programm?lang=ru&suche=PsyNight&tracking=ignored', server: ['HTTP_HOST' => 'untrusted.invalid']));
[$xpath] = seoDocument($response->getContent());
verify($xpath->evaluate('string(//link[@rel="canonical"]/@href)') === 'https://bollwerk.eventhacker.de/programm?lang=ru', 'Search/tracking and untrusted Host must not contaminate the canonical.');

$request = Request::create('/programm/1?lang=en');
$kernel->handle($request);
$event = $catalog->find('1');
foreach (['cancelled' => 'EventCancelled', 'postponed' => 'EventPostponed', 'scheduled' => 'EventScheduled'] as $status => $expected) {
    $event['status'] = $status;
    $event['title'] = '</script><img src=x onerror=alert(1)>';
    $seo = Seo::forPage($request, $event);
    $schema = json_decode($seo['json'], true, flags: JSON_THROW_ON_ERROR);
    $item = array_values(array_filter($schema['@graph'], fn ($node) => $node['@type'] === 'MusicEvent'))[0];
    verify($item['eventStatus'] === 'https://schema.org/'.$expected, 'Event state must remain explicit.');
    verify(!str_contains($seo['json'], '</script>') && $item['name'] === $event['title'], 'Untrusted event titles must not break the JSON-LD script boundary.');
    verify($item['endDate'] === '2026-12-12T06:00:00+01:00', 'Overnight end and timezone must be retained.');
}
$response = $kernel->handle(Request::create('/sitemap.xml'));
$xml = new DOMDocument;
verify($response->getStatusCode() === 200 && $xml->loadXML($response->getContent()), 'Sitemap must be valid XML.');
$xpath = new DOMXPath($xml);
$xpath->registerNamespace('s', 'http://www.sitemaps.org/schemas/sitemap/0.9');
$xpath->registerNamespace('x', 'http://www.w3.org/1999/xhtml');
$locations = [];
foreach ($xpath->query('//s:url') as $node) {
    $locations[] = $xpath->evaluate('string(s:loc)', $node);
    verify($xpath->query('x:link', $node)->length === count(Language::OPTIONS) + 1, 'Every sitemap edition needs all equivalent language links.');
}
verify(count($locations) === 43 * count(Language::OPTIONS) && count(array_unique($locations)) === count($locations), 'Sitemap must contain 43 reviewed pages in every edition without duplicates.');
verify(!str_contains(implode(' ', $locations), '232') && !str_contains(implode(' ', $locations), 'impressum'), 'Duplicate events and pending legal pages must not enter the sitemap.');
verify($kernel->handle(Request::create('/robots.txt'))->getContent() === "User-agent: *\nDisallow: /\n", 'Preview robots policy must remain unchanged until release.');
try {
    config(['seo.indexable' => true]);
    verify(str_contains($kernel->handle(Request::create('/robots.txt'))->getContent(), 'Sitemap: https://bollwerk.eventhacker.de/sitemap.xml'), 'Launch robots must advertise the owned sitemap.');
    verify($kernel->handle(Request::create('/club?lang=en'))->headers->get('X-Robots-Tag') === 'index, follow, max-image-preview:large', 'An approved future launch must allow content indexing.');
    foreach (['/programm?suche=PsyNight', '/programm?ansicht=archiv', '/impressum', '/datenschutz', '/up', '/programm/999999', '/missing'] as $path) {
        verify(str_starts_with($kernel->handle(Request::create($path))->headers->get('X-Robots-Tag'), 'noindex'), 'Utility, error, filter and pending legal pages must stay excluded: '.$path);
    }
} finally {
    config(['seo.indexable' => false]);
}
