<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class Seo
{
    private const PAGES = [
        'newsletter' => ['Newsletter | Bollwerk Köln', 'Neuigkeiten und Veranstaltungstipps aus dem Bollwerk Köln. Informationen zur Newsletter-Anmeldung mit Bestätigungs-E-Mail und jederzeitiger Abmeldung.'],
        'awareness' => ['BOLLWERK CARE | Awareness & Code of Conduct', 'Respekt, Vielfalt und Zustimmung im Bollwerk Köln: sieben Regeln für gemeinsames Feiern, Anlaufstellen und Unterstützung. Awareness-Text auf Deutsch.'],
        'drinks' => ['Getränke & Preise | Bollwerk Köln', 'Die Getränkekarte im Bollwerk Köln: Softdrinks, Bier, Wein, Shots, Longdrinks sowie Flaschen und Buckets mit Mengen und Preisen.'],
        'home' => ['Bollwerk Köln | Programm, Partys & Line-ups', 'Entdecke das Programm im Bollwerk Köln: Partys, Clubnächte, bestätigte Line-ups, Veranstaltungsmotive und Anfahrt zum Hohenzollernring.'],
        'events' => ['Programm & Line-ups | Bollwerk Köln', 'Die nächsten Veranstaltungen im Bollwerk Köln: Termine, Musikrichtungen, bestätigte Künstler und Veranstaltungsinfos am Hohenzollernring.'],
        'club' => ['Der Club am Hohenzollernring | Bollwerk Köln', 'Lerne das Bollwerk Köln kennen: Clubkultur, Musik, Fotos und Videos aus dem Club am Hohenzollernring, nahe dem Friesenplatz.'],
        'hire' => ['Club mieten & Veranstaltungen planen | Bollwerk Köln', 'Plane deine Veranstaltung im Bollwerk Köln. Informationen zur Location, technischen Ausstattung, Kontaktaufnahme und Anfahrt.'],
        'contact' => ['Kontakt & Anfahrt | Bollwerk Köln', 'So erreichst du das Bollwerk Köln am Hohenzollernring 89–93: Kontaktwege, aktuelle KVB-Abfahrten am Friesenplatz und Routenplanung.'],
        'technical-infrastructure' => ['Sound, Licht & Netzwerktechnik | Bollwerk Köln', 'Technische Ausstattung im Bollwerk Köln: verzeichnete Soundanlage, Lichttechnik und Netzwerkausstattung mit Modellen und Stückzahlen.'],
        'fire-safety' => ['Brandschutz: Artikel & Präsentation | Bollwerk Köln', 'Brandschutz im Club: verlinkter Fachartikel und Präsentation zur Brandschutzunterweisung. Unterlagen und Hinweise für das Bollwerk Köln.'],
        'terms' => ['AGB – Entwurf zur Prüfung | Bollwerk Köln', 'Allgemeine Geschäftsbedingungen des Bollwerk Cologne: vollständig ausformulierter Entwurf mit 16 Abschnitten. Die juristische Freigabe steht aus.'],
        'imprint' => ['Impressum – Angaben in Prüfung | Bollwerk Köln', 'Impressum der Bollwerk-Webseitenvorschau. Die rechtlichen Betreiberangaben befinden sich noch in Prüfung.'],
        'privacy' => ['Datenschutz – Angaben in Prüfung | Bollwerk Köln', 'Datenschutzhinweise der Bollwerk-Webseitenvorschau. Die rechtliche Prüfung der Angaben steht noch aus.'],
    ];

    public static function url(string $path, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        return rtrim(config('seo.base_url'), '/').$path.($locale === 'de' ? '' : '?lang='.$locale);
    }

    public static function robots(Request $request): string
    {
        if (!config('seo.indexable') || !$request->routeIs(...array_merge(array_keys(self::PAGES), ['event']))
            || $request->routeIs('imprint', 'privacy', 'terms') || $request->query('suche') !== null || $request->query('ansicht') !== null) {
            return 'noindex, nofollow, noarchive';
        }
        return 'index, follow, max-image-preview:large';
    }

    public static function forPage(Request $request, ?array $event = null, array $events = []): array
    {
        $event = $request->routeIs('event') ? $event : null;
        $name = $request->route()?->getName();
        $name = match ($name) { 'contact.submit' => 'contact', 'newsletter.submit' => 'newsletter', default => $name };
        [$title, $description] = self::PAGES[$name] ?? self::PAGES['home'];
        $title = __($title);
        $description = __($description);
        $path = $request->getPathInfo();
        $canonical = self::url($path);
        $image = '/assets/bollwerk-video-poster.webp';
        $imageAlt = __('Bollwerk Köln · Club & Kultur');
        if ($event) {
            $title = $event['title'].' | '.$event['start']->format('d.m.Y').' | '.__('Bollwerk Köln');
            $description = __(':title am :date im Bollwerk Köln. :category.', ['title' => $event['title'], 'date' => $event['date'], 'category' => $event['category']]);
            if (!empty($event['lineup'])) {
                $description .= ' '.__('Line-up: :artists', ['artists' => implode(', ', $event['lineup'])]);
            }
            $image = $event['artwork']['image'] ?? $image;
            $imageAlt = isset($event['artwork']) ? __($event['artwork']['alt']) : $imageAlt;
        }
        $description = Str::limit(preg_replace('/\s+/u', ' ', $description), 200);
        $alternates = [];
        foreach (array_keys(Language::OPTIONS) as $locale) {
            $alternates[$locale] = self::url($path, $locale);
        }
        $venue = [
            '@type' => 'NightClub', '@id' => config('seo.base_url').'/#venue', 'name' => __('Bollwerk Köln'),
            'url' => self::url('/club'), 'image' => config('seo.base_url').'/assets/bollwerk-video-poster.webp',
            'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Hohenzollernring 89–93', 'postalCode' => '50672', 'addressLocality' => __('Köln'), 'addressCountry' => 'DE'],
            'geo' => ['@type' => 'GeoCoordinates', 'latitude' => 50.9420093, 'longitude' => 6.9400245],
        ];
        $page = ['@type' => $request->routeIs('home', 'events') ? 'CollectionPage' : 'WebPage', '@id' => $canonical.'#webpage', 'url' => $canonical,
            'name' => $title, 'description' => $description, 'inLanguage' => app()->getLocale(), 'about' => ['@id' => $venue['@id']]];
        $graph = [$venue, $page];
        if ($event) {
            $item = self::eventData($event, $venue['@id']);
            $page['mainEntity'] = ['@id' => $item['@id']];
            $graph[1] = $page;
            $graph[] = $item;
        } elseif ($request->routeIs('home', 'events')) {
            $list = ['@type' => 'ItemList', '@id' => $canonical.'#events', 'numberOfItems' => count($events), 'itemListElement' => []];
            foreach ($events as $position => $listed) {
                $list['itemListElement'][] = ['@type' => 'ListItem', 'position' => $position + 1, 'url' => self::url('/programm/'.$listed['id']), 'name' => $listed['title']];
            }
            $graph[1]['mainEntity'] = ['@id' => $list['@id']];
            $graph[] = $list;
        }
        if (!$request->routeIs('home')) {
            $crumbs = [['@type' => 'ListItem', 'position' => 1, 'name' => __('Bollwerk Köln'), 'item' => self::url('/')]];
            if ($event) {
                $crumbs[] = ['@type' => 'ListItem', 'position' => 2, 'name' => __('Programm'), 'item' => self::url('/programm')];
            }
            $crumbs[] = ['@type' => 'ListItem', 'position' => count($crumbs) + 1, 'name' => $event['title'] ?? $title, 'item' => $canonical];
            $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => $crumbs];
        }
        $json = json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR);
        $request->attributes->set('seo_json_hash', base64_encode(hash('sha256', $json, true)));
        return compact('title', 'description', 'canonical', 'alternates', 'json', 'imageAlt') + ['robots' => self::robots($request), 'image' => config('seo.base_url').$image];
    }

    private static function eventData(array $event, string $venue): array
    {
        $url = self::url('/programm/'.$event['id']);
        $description = $event['description'];
        $data = ['@type' => 'MusicEvent', '@id' => $url.'#event', 'url' => $url, 'name' => $event['title'], 'description' => $description,
            'startDate' => ($event['date_precision'] ?? 'day') === 'time' ? $event['start']->toIso8601String() : $event['start']->format('Y-m-d'),
            'eventStatus' => 'https://schema.org/'.match ($event['status']) {'cancelled' => 'EventCancelled', 'postponed' => 'EventPostponed', default => 'EventScheduled'},
            'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode', 'location' => ['@id' => $venue]];
        if ($event['end']) {
            $data['endDate'] = $event['end']->toIso8601String();
        }
        if (isset($event['artwork'])) {
            $data['image'] = [config('seo.base_url').$event['artwork']['image']];
        }
        return $data;
    }
}
