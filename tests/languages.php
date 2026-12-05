<?php

use App\Support\Language;
use Illuminate\Http\Request;

$baseTranslations = json_decode(file_get_contents(lang_path('en.json')), true, flags: JSON_THROW_ON_ERROR);
foreach (['en', 'ru', 'es', 'nl', 'pl', 'ksh'] as $locale) {
    $translations = json_decode(file_get_contents(lang_path($locale.'.json')), true, flags: JSON_THROW_ON_ERROR);
    $localeKeys = array_keys($translations);
    $baseKeys = array_keys($baseTranslations);
    sort($localeKeys);
    sort($baseKeys);
    verify($localeKeys === $baseKeys, 'Translation keys must cover the same complete source set: '.$locale);
    foreach ($translations as $source => $translated) {
        preg_match_all('/:(?:count|title|query|checked|updated|date|time|position|total|artists|category)\b/', $source, $expected);
        preg_match_all('/:(?:count|title|query|checked|updated|date|time|position|total|artists|category)\b/', $translated, $actual);
        sort($expected[0]);
        sort($actual[0]);
        verify($expected[0] === $actual[0] && is_string($translated) && $translated !== '', 'Translation placeholders must be complete: '.$locale.' '.$source);
    }
}
foreach (array_keys(Language::OPTIONS) as $locale) {
    foreach (['/', '/programm', '/programm/1', '/club', '/awareness', '/getraenke', '/mieten', '/kontakt', '/technik', '/brandschutz', '/impressum', '/datenschutz', '/anfahrt/karte', '/fahrplan/friesenplatz'] as $path) {
        $response = $kernel->handle(Request::create($path.'?lang='.$locale));
        verify($response->getStatusCode() === 200 && $response->headers->get('Content-Language') === $locale, 'Localized page must render in its requested language: '.$path.' '.$locale);
        verify(str_contains($response->getContent(), '<html lang="'.$locale.'">'), 'Document language must match translated copy: '.$path.' '.$locale);
        if ($locale === 'nl' && $path !== '/fahrplan/friesenplatz') {
            $localizedHtml = $response->getContent();
            if (in_array($path, ['/impressum', '/datenschutz', '/agb'], true)) {
                $legalDom = new DOMDocument;
                libxml_use_internal_errors(true);
                $legalDom->loadHTML('<?xml encoding="UTF-8">'.$localizedHtml);
                libxml_clear_errors();
                $legalXpath = new DOMXPath($legalDom);
                foreach ($legalXpath->query('//*[@lang="de"]') as $germanBlock) {
                    $germanBlock->parentNode->removeChild($germanBlock);
                }
                $localizedHtml = $legalDom->saveHTML();
            }
            verify(!str_contains($localizedHtml, 'Köln') && !str_contains($localizedHtml, 'KÖLN'), 'Dutch city copy, accessible labels and metadata must use Keulen: '.$path);
            verify(str_contains($response->getContent(), 'Keulen') || str_contains($response->getContent(), 'KEULEN'), 'Dutch pages must retain the localized venue city: '.$path);
        }
    }
    $response = $kernel->handle(Request::create('/programm?lang='.$locale));
    $expectedLink = '/programm/1'.($locale === 'de' ? '' : '?lang='.$locale);
    verify(str_contains($response->getContent(), 'href="'.$expectedLink.'"'), 'Event detail navigation must preserve language: '.$locale);
    verify(str_contains($response->getContent(), 'name="lang" value="'.$locale.'"'), 'Search must preserve language: '.$locale);
}
$kernel->handle(Request::create('/club?lang=en'));
verify(Language::url('/club#video') === '/club?lang=en#video', 'Locale must precede fragments.');
verify(Language::url('/programm?ansicht=archiv') === '/programm?ansicht=archiv&lang=en', 'Locale must preserve existing query parameters.');
$response = $kernel->handle(Request::create('/programm?ansicht=archiv&suche=PsyNight&lang=ru'));
verify(str_contains($response->getContent(), 'name="suche" value="PsyNight"') && str_contains($response->getContent(), 'name="ansicht" value="archiv"'), 'Language selector must retain search and archive filters.');
foreach (['fr', 'zz', '<script>alert(1)</script>', ['ru']] as $invalid) {
    $response = $kernel->handle(Request::create('/club', 'GET', ['lang' => $invalid]));
    verify($response->getStatusCode() === 200 && $response->headers->get('Content-Language') === 'de', 'Unsupported language input must safely fall back to German.');
}
$response = $kernel->handle(Request::create('/club'));
verify($response->headers->get('Content-Language') === 'de', 'Locale must not leak between requests.');
verify(str_contains($response->getContent(), '50672 Köln'), 'Dutch city localization must preserve the German address.');
$response = $kernel->handle(Request::create('/kontakt?lang=nl'));
verify(str_contains($response->getContent(), '50672 Keulen') && str_contains($response->getContent(), '"addressLocality":"Keulen"'), 'Dutch contact copy and structured address must agree on Keulen.');
$response = $kernel->handle(Request::create('/anfahrt/karte?lang=nl'));
verify(str_contains($response->getContent(), 'data-club-label="Bollwerk Keulen"'), 'The interactive map must receive its translated venue label.');

$response = $kernel->handle(Request::create('/mieten?lang=nl'));
verify(str_contains($response->getContent(), 'Vertel ons wat je van plan bent.'), 'Dutch pages must render translated visitor copy instead of source-language fallback.');
verify(str_contains($response->getContent(), 'property="og:locale" content="nl_NL"'), 'Dutch sharing metadata must use the Netherlands locale.');
$response = $kernel->handle(Request::create('/programm/1?lang=nl'));
verify(str_contains($response->getContent(), 'vr., 11 december 2026') && str_contains($response->getContent(), '23:00 uur'), 'Dutch event dates and time labels must be localized without changing the event time.');
$response = $kernel->handle(Request::create('/programm?lang=nl&suche=no-matching-event'));
verify(str_contains($response->getContent(), 'Probeer een andere zoekterm of kom later terug.'), 'Dutch empty search must render its translated guidance.');

$response = $kernel->handle(Request::create('/mieten?lang=pl'));
verify(str_contains($response->getContent(), 'Opowiedz nam, co planujesz.'), 'Polish pages must render informal singular visitor copy instead of source-language fallback.');
verify(str_contains($response->getContent(), 'property="og:locale" content="pl_PL"'), 'Polish sharing metadata must use the Polish locale.');
$response = $kernel->handle(Request::create('/programm/1?lang=pl'));
verify(str_contains($response->getContent(), '11 grudnia 2026') && str_contains($response->getContent(), 'Godzina: 23:00'), 'Polish event dates and time labels must be localized without changing the event time.');
$response = $kernel->handle(Request::create('/programm?lang=pl&suche=no-matching-event'));
verify(str_contains($response->getContent(), 'Spróbuj innego hasła wyszukiwania lub wróć później.'), 'Polish empty search must render its translated guidance.');
$response = $kernel->handle(Request::create('/getraenke?lang=pl'));
verify(str_contains($response->getContent(), 'Skomponuj swój drink') && str_contains($response->getContent(), 'Dodatkowy shot w drinku: +3,00 €.'), 'The current Polish drinks menu must render informal copy and the unchanged source surcharge.');
verify(str_contains($response->getContent(), 'To nasz standardowy cennik.') && str_contains($response->getContent(), 'Obowiązuje cennik wywieszony lub dostępny na miejscu w klubie.'), 'The Polish menu must preserve the published standard-price and in-club authority notice.');
