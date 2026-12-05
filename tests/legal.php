<?php

use Illuminate\Http\Request;

foreach (['privacy' => ['/datenschutz', 25], 'terms' => ['/agb', 16]] as $name => [$path, $count]) {
    $document = json_decode(file_get_contents(resource_path('content/legal/'.$name.'.de.json')), true, 512, JSON_THROW_ON_ERROR);
    $response = $kernel->handle(Request::create($path));
    $html = $response->getContent();
    verify($response->getStatusCode() === 200, 'Legal route must render: '.$path);
    verify(str_contains($html, 'Entwurfsfassung') && str_contains($html, 'zur Ansicht auf der Vorschauseite freigegeben'), 'The approved preview must retain the draft and final-review boundary.');
    verify(array_column($document['sections'], 'number') === range(1, $count), 'Source section order must remain complete.');
    verify($document['version'] === '1.2', 'Authored additions need their own draft revision.');
    foreach ($document['sections'] as $section) {
        verify(!preg_match('/\[[^\]]*(?:ergänzen|bestätigen|Prüfung)[^\]]*\]/ui', $section['body']), 'Editorial placeholders must be replaced with actual drafted clauses.');
    }
    $dom = new DOMDocument;
    libxml_use_internal_errors(true);
    $dom->loadHTML('<?xml encoding="UTF-8">'.$html);
    libxml_clear_errors();
    $xpath = new DOMXPath($dom);
    verify($xpath->query('//article//section/h2')->length === $count, 'Every source section must reach the rendered document.');
    foreach ($document['sections'] as $section) {
        $prefix = $name === 'privacy' ? 'datenschutz-' : 'agb-';
        verify($xpath->query('//h2[@id="'.$prefix.$section['number'].'"]')->length === 1, 'Every section needs a unique accessible anchor.');
    }
    verify(str_contains($html, 'RE Ring Event GmbH') && !str_contains($html, ':club_name'), 'Central club identity must be resolved.');
    verify(str_contains($html, 'keine pauschale Einwilligung') && str_contains($html, 'unkenntlich gemacht'), 'Guest-face protection and no blanket consent must be retained.');
    verify(str_contains($response->headers->get('Content-Security-Policy'), "'sha256-"), 'Legal JSON-LD must retain its exact CSP hash.');
}
foreach (['/', '/programm', '/programm/1', '/club', '/getraenke', '/mieten', '/kontakt', '/technik', '/brandschutz', '/impressum', '/agb', '/datenschutz'] as $path) {
    $response = $kernel->handle(Request::create($path));
    $footer = explode('<footer', $response->getContent())[1] ?? '';
    foreach (['/impressum', '/agb', '/datenschutz'] as $href) {
        verify(str_contains($footer, 'href="'.$href.'"'), 'Persistent legal footer link missing: '.$path.' '.$href);
    }
}
$response = $kernel->handle(Request::create('/impressum'));
verify(str_contains($response->getContent(), config('legal.website.street')) && str_contains($response->getContent(), config('legal.website.register')), 'Verified website provider details must be centralized.');
verify(config('legal.approved') === false, 'The incomplete source must not acquire implicit legal sign-off.');
verify(config('legal.verified.terms_operational_policies') === false, 'Authored policy proposals must not become verified operational facts.');
exec(escapeshellarg(PHP_BINARY).' '.escapeshellarg(base_path('scripts/check-legal-release.php')).' 2>&1', $gateOutput, $gateStatus);
verify($gateStatus === 1 && str_contains(implode("\n", $gateOutput), 'LEGAL RELEASE HOLD'), 'Incomplete legal release must fail with a real nonzero exit.');
exec(escapeshellarg(PHP_BINARY).' '.escapeshellarg(base_path('scripts/check-legal-release.php')).' --preview bollwerk.eventhacker.de 2>&1', $previewOutput, $previewStatus);
verify($previewStatus === 0 && str_contains(implode("\n", $previewOutput), 'Reviewed legal preview gate passed.'), 'Reviewed exact-host preview must pass its independent gate.');
exec(escapeshellarg(PHP_BINARY).' '.escapeshellarg(base_path('scripts/check-legal-release.php')).' --preview unrelated.invalid 2>&1', $wrongHostOutput, $wrongHostStatus);
verify($wrongHostStatus === 1, 'Preview approval must not authorize another hostname.');

$fixture = storage_path('framework/legal-release-'.bin2hex(random_bytes(6)));
foreach (['scripts', 'config', 'resources/content/legal'] as $directory) {
    mkdir($fixture.'/'.$directory, 0700, true);
}
copy(base_path('scripts/check-legal-release.php'), $fixture.'/scripts/check-legal-release.php');
$fixtureLegal = require config_path('legal.php');
$fixtureSeo = require config_path('seo.php');
$writeFixture = function () use ($fixture, &$fixtureLegal, &$fixtureSeo): void {
    file_put_contents($fixture.'/config/legal.php', '<?php return '.var_export($fixtureLegal, true).';');
    file_put_contents($fixture.'/config/seo.php', '<?php return '.var_export($fixtureSeo, true).';');
    foreach (['terms', 'privacy'] as $name) {
        copy(resource_path('content/legal/'.$name.'.de.json'), $fixture.'/resources/content/legal/'.$name.'.de.json');
    }
};
$fixtureStatus = function () use ($fixture): int {
    exec(escapeshellarg(PHP_BINARY).' '.escapeshellarg($fixture.'/scripts/check-legal-release.php').' --preview bollwerk.eventhacker.de 2>&1', $output, $status);
    return $status;
};
try {
    $writeFixture();
    verify($fixtureStatus() === 0, 'Unchanged approved preview fixture must pass.');
    file_put_contents($fixture.'/resources/content/legal/terms.de.json', "\n", FILE_APPEND);
    verify($fixtureStatus() === 1, 'Document changes must invalidate the recorded preview approval.');
    $writeFixture();
    $fixtureSeo['indexable'] = true;
    $writeFixture();
    verify($fixtureStatus() === 1, 'Preview approval must not enable an indexable launch.');
    $fixtureSeo['indexable'] = false;
    $fixtureLegal['preview_approval']['reference'] = '';
    $writeFixture();
    verify($fixtureStatus() === 1, 'Missing operator approval must reject a preview release.');
} finally {
    foreach (['scripts/check-legal-release.php', 'config/legal.php', 'config/seo.php', 'resources/content/legal/terms.de.json', 'resources/content/legal/privacy.de.json'] as $file) {
        unlink($fixture.'/'.$file);
    }
    foreach (['resources/content/legal', 'resources/content', 'resources', 'scripts', 'config', ''] as $directory) {
        rmdir($fixture.($directory === '' ? '' : '/'.$directory));
    }
}
