# Preview content and provenance

Reviewed on 4 December 2026 for repository issue 3.

## Published facts

- The current public EventRadar connector returned eight Bollwerk announcements.
  The immutable reviewed response is preserved as `resources/content/events.json`.
  It includes source URLs and the upstream observation timestamp. This is a
  snapshot, not an installed continuous synchronization service.
- The two PsyNight VI announcements (IDs 1 and 232) have the same normalized
  title and local date. The preview displays ID 1 once. No unrelated venue is
  included. Date-only records never claim a midnight opening time.
- The address and nearby Friesenplatz station match the existing reviewed
  Eventhacker venue mapping. No additional transport times are promised.
- The official Instagram address matches the established Bollwerk profile.
- Introductory and hire-page copy is newly drafted from these facts. Capacity,
  equipment, prices, contact addresses and opening hours remain unclaimed.

## Media

The official `BollwerkLogo.PNG` was retrieved through the configured private
Nextcloud AgentUp. Its original remains in private skill output. The website
contains white lossless WebP and PNG derivatives for the dark background.
The original alpha channel and 400 × 73 proportions are retained. The PNG is
the fallback for unsupported or failed WebP decoding; the original is preserved. No private media URL is
stored in this repository.

The located Dirk Auschner photograph has an existing authorization limited to
the Eventhacker venue page and gallery. It is not included in this website.
Event posters are not copied from third-party social sources. The hero is an
original CSS graphic. The old homepage background video has not been located
or imported. There is no claim that the requested original video is complete.

## Pending source material and review

- The private WordPress WXR export has not been supplied to this checkout.
- `bollwerk.cologne` is absent from the current domain whitelist and was not
  accessed. Its content must not be inferred from similar domain names.
- Legal operator, imprint, privacy text, direct contact information and hire
  conditions require confirmation. Legal pages visibly identify missing data.
- A scoped, versioned upstream calendar interface and cancellation refresh
  workflow must be completed before claiming ongoing synchronization.

## Updating the preview calendar

Obtain a fresh public Bollwerk-only result through the authorized EventRadar
connector. Retain all returned IDs, statuses, source URLs and timestamps in
the same snapshot envelope. Review date, venue, duplicates and cancellations;
replace the complete snapshot instead of appending or maintaining another event
editor. Run `php tests/verify.php`, review changed pages and publish a focused
release. Do not copy the Eventhacker database or unpublished events.
