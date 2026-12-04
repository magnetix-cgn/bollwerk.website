<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use RuntimeException;

class EventCatalog
{
    private const VENUES = ['Bollwerk Köln', 'Bollwerk Club, Hohenzollernring 89, 50672 Köln'];

    public function __construct(private ?string $path = null) {}

    public function snapshot(): array
    {
        $path = $this->path ?? base_path('resources/content/events.json');
        $snapshot = json_decode(file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
        if (($snapshot['version'] ?? null) !== 1 || !is_array($snapshot['events'] ?? null)) {
            throw new RuntimeException('Invalid reviewed event snapshot.');
        }
        return $snapshot;
    }

    public function all(): array
    {
        $events = [];
        $seen = [];
        foreach ($this->snapshot()['events'] as $event) {
            if (!in_array($event['venue'] ?? '', self::VENUES, true)
                || !in_array($event['status'] ?? '', ['scheduled', 'cancelled', 'postponed'], true)) {
                continue;
            }
            $start = CarbonImmutable::parse($event['starts_at'])->timezone('Europe/Berlin');
            $identity = Str::slug($event['title']).'|'.$start->format('Y-m-d');
            if (isset($seen[$identity])) {
                continue;
            }
            $seen[$identity] = true;
            $event['slug'] = (string) $event['id'];
            $event['description'] = __($event['description']);
            $event['category'] = __($event['category']);
            $event['start'] = $start;
            $event['end'] = !empty($event['ends_at']) ? CarbonImmutable::parse($event['ends_at'])->timezone('Europe/Berlin') : null;
            $event['date'] = $start->locale(\App\Support\Language::dateLocale())->isoFormat('ddd, D MMMM YYYY');
            $event['time'] = ($event['date_precision'] ?? 'day') === 'time' ? __('Uhrzeit: :time', ['time' => $start->format('H:i')]) : __('Uhrzeit folgt');
            $event['past'] = ($event['end'] ?? $start->endOfDay())->isPast();
            $event['month'] = $start->locale(\App\Support\Language::dateLocale())->translatedFormat('M');
            $event['status_label'] = match ($event['status']) {
                'cancelled' => __('Abgesagt'), 'postponed' => __('Verschoben'), default => null,
            };
            $events[] = $event;
        }
        usort($events, fn ($a, $b) => $a['start']->getTimestamp() <=> $b['start']->getTimestamp());
        return $events;
    }

    public function upcoming(): array
    {
        return array_values(array_filter($this->all(), fn ($event) => !$event['past']));
    }

    public function find(string $id): ?array
    {
        foreach ($this->all() as $event) {
            if ($event['slug'] === $id) {
                return $event;
            }
        }
        return null;
    }
}
