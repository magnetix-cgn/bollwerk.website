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
}
