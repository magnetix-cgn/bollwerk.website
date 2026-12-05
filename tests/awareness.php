<?php

use App\Support\Language;
use Illuminate\Http\Request;

foreach (array_keys(Language::OPTIONS) as $locale) {
    $response = $kernel->handle(Request::create('/awareness?lang='.$locale));
    $document = new DOMDocument;
    libxml_use_internal_errors(true);
    $document->loadHTML('<?xml encoding="UTF-8">'.$response->getContent());
    libxml_clear_errors();
    $xpath = new DOMXPath($document);
    verify($xpath->query('//main//div[@lang="de"]')->length === 1, 'The supplied German awareness text must retain its actual language.');
    verify($xpath->query('//main//h2')->length === 8 && $xpath->query('//main//h3')->length === 5, 'All seven rules and five concept sections must be present.');
    verify($xpath->query('//main//li')->length === 5, 'All five support contacts must be listed.');
    verify($xpath->query('//nav[@id="navigation"]/a[@aria-current="page" and contains(@href,"/awareness")]')->length === 1, 'Awareness must be discoverable and selected in the main navigation.');
    foreach (['Du musst keinen Vorfall beweisen, um Unterstützung zu erhalten.',
        'Betroffene tragen niemals die Verantwortung für einen solchen Übergriff.',
        'Niemand soll aus Angst vor Konsequenzen auf medizinische Hilfe verzichten.',
        'Awareness-Team, sofern vor Ort', 'BOLLWERK COLOGNE'] as $required) {
        verify(str_contains($response->getContent(), $required), 'Critical source wording must remain intact: '.$required);
    }
    if ($locale !== 'de') {
        verify(str_contains($response->getContent(), __("Der Awareness-Text ist derzeit auf Deutsch verfügbar.")), 'Other editions must explain the German source language.');
    }
}
