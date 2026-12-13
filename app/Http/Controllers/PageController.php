<?php

namespace App\Http\Controllers;

use App\Services\EventCatalog;
use Illuminate\Http\Request;

class PageController
{
    public function home(EventCatalog $catalog)
    {
        return view('home', ['events' => array_slice($catalog->upcoming(), 0, 4), 'snapshot' => $catalog->snapshot()]);
    }

    public function events(Request $request, EventCatalog $catalog)
    {
        $archive = $request->query('ansicht') === 'archiv';
        $query = trim(mb_substr((string) $request->query('suche', ''), 0, 100));
        $events = array_values(array_filter($catalog->all(), fn ($event) => $event['past'] === $archive
            && ($query === '' || mb_stripos($event['title'].' '.$event['category'].' '.$event['description'], $query) !== false)));
        return view('events', compact('events', 'archive', 'query') + ['snapshot' => $catalog->snapshot()]);
    }

    public function event(string $id, EventCatalog $catalog)
    {
        $event = $catalog->find($id);
        abort_unless($event, 404);
        return view('event', compact('event') + ['snapshot' => $catalog->snapshot()]);
    }
    public function sitemap(EventCatalog $catalog)
    {
        $paths = ['/', '/programm', '/club', '/awareness', '/getraenke', '/mieten', '/kontakt', '/newsletter', '/technik', '/brandschutz'];
        foreach ($catalog->all() as $event) {
            $paths[] = '/programm/'.$event['id'];
        }
        return response()->view('sitemap', compact('paths'))->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots()
    {
        $rules = config('seo.indexable') ? "User-agent: *\nAllow: /\nSitemap: ".config('seo.base_url')."/sitemap.xml\n" : "User-agent: *\nDisallow: /\n";
        return response($rules)->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
