<?php

use App\Support\Language;
use Illuminate\Http\Request;

// Review totals independently against the two source cards and later correction.
$expectedPrices = [
    [500, 500, 400],
    [800, 800, 800, 700, 700, 700, 500, 500],
    [300, 400, 400, 400, 400, 400, 400],
    [300, 300, 300, 400, 400, 400, 300, 300, 300, 400, 300, 200],
    [600, 600, 400, 500, 500, 500, 400],
    [800, 1000, 1000, 1000, 1000, 1000, 1000, 1000, 1200, 1200, 1200, 1200],
    [15000, 15000, 15000, 15000, 13000, 13000, 20000, 13000, 15000, 1500, 2500, 3000, 3000, 20000],
];
verify(array_map(fn ($section) => array_column($section['items'], 2), config('drinks.sections')) === $expectedPrices, 'Prices must match the reviewed cards with both corrected spritzers at five euros.');
foreach (array_keys(Language::OPTIONS) as $locale) {
    $response = $kernel->handle(Request::create('/getraenke?lang='.$locale));
    $html = $response->getContent();
    $document = new DOMDocument;
    @$document->loadHTML('<?xml encoding="utf-8" ?>'.$html);
    $xpath = new DOMXPath($document);
    $tables = $xpath->query('//table[contains(@class,"drinks-table")]');
    verify($response->getStatusCode() === 200 && $tables->length === 7, 'Every edition needs all seven menu categories: '.$locale);
    foreach ($tables as $index => $table) {
        $prices = [];
        foreach ($xpath->query('.//tbody/tr/td[last()]', $table) as $cell) {
            $prices[] = (int) round((float) str_replace(',', '.', trim(str_replace('€', '', $cell->textContent))) * 100);
        }
        verify($prices === $expectedPrices[$index], 'Language changes must preserve every selling price: '.$locale.' '.$index);
    }
    $link = '/getraenke'.($locale === 'de' ? '' : '?lang='.$locale);
    verify(str_contains($html, 'href="'.$link.'"  aria-current="page"'), 'Drinks navigation must preserve the selected language: '.$locale);
    verify(str_contains($html, e(__('Extra-Shot im Longdrink: +3,00 €.'))) && str_contains($html, e(__('Alle Spirituosen-Buckets enthalten 2 Liter Mischgetränke oder 4 Dosen Red Bull. Jeder weitere Liter Mischgetränk kostet 10,00 €.'))), 'Both source surcharges must be visible: '.$locale);
    if ($locale !== 'de') {
        verify(!str_contains($html, 'Von Wasser und Kölsch bis zu Longdrinks, Flaschen und Buckets.'), 'The menu introduction must be translated: '.$locale);
    }
}
