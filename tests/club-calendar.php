<?php

// Review privacy, date precision and coexistence with richer event announcements.
$clubEvents = array_filter($catalog->all(), fn ($event) => str_starts_with((string) $event['id'], 'club-calendar-'));
verify(count($clubEvents) === 23, 'The reviewed club calendar retains 23 public dates after the operator withdrawal.');
foreach ($clubEvents as $event) {
    verify(!isset($event['artwork']) && !isset($event['lineup']) && !isset($event['ticket_url']), 'Unverified event details must not be invented.');
    verify($event['source']['url'] === 'https://bollwerk.cologne/programm', 'The private source document must not be linked publicly.');
    verify($event['url'] === $event['source']['url'], 'Club-only events must not claim an EventRadar record.');
    if ($event['id'] !== 'club-calendar-2027-04-30') {
        verify($event['time'] === 'Uhrzeit folgt' && $event['end'] === null, 'Unknown opening and end times must remain unknown.');
    }
}
verify($catalog->find('club-calendar-2027-04-30')['start']->format('H:i') === '19:00'
    && $catalog->find('club-calendar-2027-04-30')['end']->format('H:i') === '23:00', 'Explicit inline hours must be retained.');
foreach (['2027-01-21', '2027-01-22', '2027-02-08', '2027-03-19', '2027-04-10', '2027-04-29', '2027-05-21'] as $date) {
    verify($catalog->find('club-calendar-'.$date) === null, 'Private, tentative or ambiguous bookings must remain unpublished.');
}
foreach (['2026-12-18', '2026-12-19', '2026-12-31', '2027-01-15', '2027-01-29', '2027-02-27'] as $date) {
    verify($catalog->find('club-calendar-'.$date) === null, 'Existing reviewed editions must not be duplicated.');
}
verify($catalog->find('700')['start']->format('H:i') === '20:00', 'A conflicting calendar note must not silently overwrite confirmed organizer hours.');
verify($catalog->find('club-calendar-2026-12-16') === null, 'The operator-withdrawn Dart Night must remain unpublished.');
