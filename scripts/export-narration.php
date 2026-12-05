<?php

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$catalog = new App\Services\EventCatalog;
$paths = ['/', '/club', '/kontakt', '/mieten', '/brandschutz', '/technik', '/impressum', '/datenschutz', '/programm',
    ...array_map(fn ($event) => '/programm/'.$event['id'], $catalog->upcoming())];
$records = [];
foreach (array_keys(App\Support\Language::OPTIONS) as $locale) {
    foreach ($paths as $path) {
        $request = Illuminate\Http\Request::create('https://bollwerk.eventhacker.de'.$path.'?lang='.$locale);
        $response = $kernel->handle($request);
        if ($response->getStatusCode() !== 200) {
            throw new RuntimeException('Narration source failed: '.$path);
        }
        $text = App\Support\Narration::text($response->getContent());
        if ($text === '') {
            throw new RuntimeException('Empty narration source: '.$path);
        }
        $records[] = ['locale' => $locale, 'path' => $path, 'text' => $text, 'source_sha256' => hash('sha256', $text)];
        $kernel->terminate($request, $response);
    }
}
echo json_encode($records, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR), PHP_EOL;
