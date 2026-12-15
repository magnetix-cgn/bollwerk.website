# Preview content and provenance

## Operator-supplied club calendar, 13 December 2026

The operator supplied the current club workbook privately and authorized adding
its public events to the programme. A reviewed reconciliation found 37 future
nonempty date rows: 24 additional public events, six existing editions and seven
withheld private, tentative, holiday-only or ambiguous entries. Organizer names,
private source links, contact data and the workbook itself are not published.

Preserve all existing event IDs, artwork and confirmed hours. TECHNOLiEBE has a
conflicting 23:00 workbook note; its confirmed organizer start remains 20:00
pending resolution. On 15 December 2026 the operator explicitly confirmed
removing Dart Night on 16 December 2026 from the published programme. Its
club-calendar-2026-12-16 entry is withdrawn; preserve this correction on any
future workbook import. TECHNOLiEBE on that date remains published. Unknown
hours remain unknown; the Feiern wie Früher organizer poster supplies 18:00–23:00, explicitly
confirmed by the operator on 15 December 2026 in place of the workbook 19:00 note.
No artwork, line-up, ticket or recurrence is inferred. The private reconciliation
retains the exact source rows and exclusions outside Git.

This remains a reviewed snapshot. The requested daily import on Alpha India is
not installed: the Google connector can read the restricted workbook, while the
unauthenticated server export returns HTTP 401. A separately verified Google
read credential on Alpha India is required before unattended fetching can be
claimed. No sharing, account permission or browser session was changed.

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
The original alpha channel and 400 × 73 proportions are retained. Header and footer use the small PNG directly at a content-versioned URL, with
explicit original dimensions and high fetch priority for the header. If that
request fails, the existing site script displays a readable brand-name fallback
instead of a broken image. The WebP derivative and original are preserved. No private media URL is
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

## Event artwork and existing video follow-up — 4 December 2026

The operator explicitly requested the existing event images/logos. Seven event
artwork originals were retrieved from AgentUp and matched byte-for-byte to the
reviewed EventRadar source hashes. Local WebP thumbnails and full posters retain
the entire artwork without cropping, including their original event branding.
The separately supplied PsyNight PNG wordmark has a lossless WebP derivative.
Originals and private transfer receipts remain in skill-local output; no private
media URL is embedded in the website or this repository.

The club page plays the existing full 58.84-second “Bollwerk Drohne” video by
MAGNETiX from the already deployed Eventhacker media endpoint. Its existing
AgentUp source and original local download were verified. The still poster was
retrieved from that exact AgentUp release. Playback requires an explicit user
action and retains the original sound; preload is disabled. The media policy
allows this exact existing HTTPS host. This is not a claim that the old
homepage video or the newly offered Tom video has been obtained. Tom's file
has not yet been supplied in this task.

## Public transport and route planning — 4 December 2026

The operator requested a current timetable and route plan. The homepage and
contact page show the official KVB departure widget for Friesenplatz, station
900000030, reusing the already verified Eventhacker station identity. The
current official KVB stop page confirms the location and provides up-to-date
printed timetable links. No date or time is pinned; the provider widget
refreshes automatically. No departure snapshot or invented punctuality is used.
The old skill QR API returned HTTP 403; it was not bypassed. The official
supported widget endpoint returned HTTP 200 and is used instead.

The widget runs in a separate local iframe with the existing Eventhacker
sandbox pattern and a route-specific provider CSP. The main preview keeps its
script policy restricted to self. A local raster map marks the reviewed club and station coordinates, using the
existing ecosystem Leaflet 1.9.4 files with their unchanged BSD license.
OpenStreetMap tile attribution and source links are retained. The official
OpenStreetMap embed required unavailable WebGL in the test browser, so the
raster map is used without changing browser security or GPU settings. Google
Maps links provide transit planning from the visitor's start and a walking
route from the reviewed Friesenplatz coordinates. No travel time or accessible
entrance is asserted without a provider result. External-provider loading and
route destinations are described beside the controls.

## Operator-selected impressions clip — 4 December 2026

The operator supplied the exact private Nextcloud file share for a 44.096-second
1920 × 1080 impressions clip. The complete original video/audio decode passed.
The original, web derivative, matching poster and private manifest were preserved
through AgentUp with full hash/byte readback. The source link and original
filename remain private. No unverified author name is published.

The web derivative is 1280 × 720, 25 fps, H.264/AAC with MP4 fast-start, 44.08
seconds and 7,589,421 bytes. No gain or normalization filter was applied. A
content-addressed same-origin runtime file replaces the prior film in the club
player. The original source remains unchanged. This media change is independent
of the still-unapproved Google Maps resource domains.

## Awareness and code of conduct

The operator supplied the complete BOLLWERK CARE text on 5 December 2026 and
explicitly requested publication under Awareness. The /awareness page retains
that German wording in full, including all seven rules, the five support-policy
sections and the closing statement. Other language editions localize navigation
and metadata and explicitly identify the German source text; its container is
marked lang="de". No operational contacts or reporting channels are invented.

## PsyNight VI responsive trailer — 10 December 2026

The operator requested the landscape trailer on desktop and the portrait
trailer on mobile for the existing PsyNight event detail page. Both reviewed
sources were retrieved from the configured AgentUp; their hashes match the
previously delivered ticket revision and portrait start-screen release.
Originals remain intact in private skill-local output. No private transfer
link or configuration is published.

The landscape original is 1920 × 1080, 19.413 seconds, SHA-256
773390fa2e9340dd0a188f8336c31acaddc01d91b0964a3e05ccb03a66e780dd.
The portrait original is 1080 × 1920, 21.066667 seconds, SHA-256
8be6c2bd15022df869e2c903e105484f6fa31d6cb6c61e732dd9e96ff8ad436c.
Both originals and web derivatives passed complete video/audio decoding.

Same-origin H.264/AAC MP4 derivatives retain the complete frames and original
audio without gain changes: 1280 × 720 (3,491,045 bytes) and 720 × 1280
(5,052,764 bytes), with fast-start metadata and matching WebP posters.
Below 768 CSS pixels the player selects portrait; larger viewports select
landscape. Changing that breakpoint pauses playback and selects the matching
file and poster. Native source media queries provide a JavaScript-free fallback.
The single inline player has controls, no autoplay and preload disabled; preload is disabled as a browser hint; browsers may still request media before playback. The original event artwork is retained.


## Latest PsyNight film replaces detail artwork — 10 December 2026

The operator corrected the requested placement and source: use the latest long
film with the new track instead of the upper event poster. The exact latest
145-second 1024 × 576 H.264/AAC film was retrieved from AgentUp and matches
SHA-256 b99a2d5ddf902b3cec73796dcb755af5e9b4c4eb7d95c28b5085866b8a6a2db9.
This is the newest source already reviewed for Eventhacker Door 9, with glowing
landscapes, mandalas and space scenes. Full decoding passed. Its unchanged MP4
preserves complete frames and soundtrack. Credit: Psy Groove In Da Room 2026,
Domi (møvenmann), audio label chilq!.

The event detail shows this single player in the former artwork position. Other
events retain their artwork. The original 16:9 composition fits desktop and
mobile without cropping; the older short portrait film is no longer selected.
A matching WebP poster is extracted from the new film. Controls and intentional
inline playback remain; preload=none is a browser hint, not a guarantee of zero
network requests. The prior event poster remains available for listings.


## Programme refresh, 13 December 2026

The current public EventRadar Bollwerk search returned the four unchanged future
records 313, 314, 315 and 316. The confirmed PsyNight VII announcement was added
under the stable local identifier `psynight-vii`, rather than inventing a Radar ID.
Official source: https://psynight.de/ . Tickets:
https://tickethype.net/artsculturegermanyev/PSYNIGHTVII/ .
The event starts on 15 January 2027 at 23:00 Europe/Berlin; its end time and
line-up remain unconfirmed. The VI edition and its media remain in the archive.
The approved AgentUp-derived 1280x960 WebP is reused byte-for-byte, SHA-256
`d5acc8bdf9cb13d6052eb5df4ab2685f127a1d1689956af1a008695af962f20f`.
The source note now describes both Radar and organizer announcements. This
is a reviewed snapshot; automatic synchronization is still not installed.


## Missing programme reconciliation, 13 December 2026

The operator requested a broader search and the missing published Bollwerk
announcements. TECHNOLiEBE #XMADNESS is confirmed by Apollo's Resident Advisor
listing at https://ra.co/events/2600671: 16 December, 20:00 until 17 December,
05:00, Europe/Berlin. The reviewed source leaves the line-up unannounced.
Convergenz Cologne is confirmed by the organizer's Eventfrog listing:
https://eventfrog.de/de/p/partys/electronic-edm/convergenz-cologne-koeln-7518592450161584584.html
The operator explicitly authorized that exact source for this task. It runs
29 January 2027, 22:00 until 30 January, 05:00, with D-L8, Le Broker, CREST and
Rav3art announced so far. Admission is 18+. No artwork was imported for either
event; the programme preserves its artwork column without fabricating a flyer.

Central event IDs are 700 and 702. PsyNight VII is also reconciled centrally as
701; its existing local stable identifier and media remain unchanged. The Radar
publication preserves every prior public object and its artwork. GreenKomm and
the AbiFUN Goodbye party were excluded because their sources name Nachtflug.
The authorized public Bollwerk calendar export returned no current occurrences;
this does not establish that the club has no further events.


## Confirmed SLUTHOUSE hours, 13 December 2026

The organizer listing at https://ra.co/events/2590526 explicitly names Bollwerk
Cologne, 19 December 2026, 23:00–07:00. Store the end on 20 December in
Europe/Berlin, preserving the existing edition ID and artwork. Updated the
programme metadata, description and six translated descriptions.


## Confirmed GRLS GRL hours, 13 December 2026

The operator explicitly authorized the specific Eventbrite source for this
recheck. Direct HTTPS retrieval confirms the organizer GRLS GRL EVENT, the
Bollwerk Cologne venue, 18 December 2026 at 23:00 and 19 December at 05:00
(Europe/Berlin), in both the listing and structured SocialEvent metadata:
https://www.eventbrite.de/e/cologne-grls-grl-1-year-anniversary-3-tickets-2005223853525
Preserve the existing edition ID and artwork; update the description and all
existing translations. This task-specific access permission does not change
the central domain whitelist or grant unrelated Eventbrite access.


## TECHNOLiEBE image replacement, 15 December 2026

The operator supplied the dancefloor photo for event 700 on 16 December 2026.
The original JPEG was preserved through conditional AgentUp creation and full
byte readback (SHA-256 7af470391222cc7c1210375a3e07a7180bba6bdef3a60dcb7c6236de07c73267).
Complete-frame WebP derivatives replace the prior poster and thumbnail only
for this event. Its identity, dates, source and description are preserved.


## Convergenz artist artwork, 15 December 2026

The operator authorized the second carousel slide of the organizer announcement:
https://www.instagram.com/convergenz.cgn/p/Dgva0CVAoz2/ . Published 9 December,
it explicitly names Convergenz, MEDiQAL, 29 January 2027 and Bollwerk Köln.
This is an artist-specific event poster, not a complete line-up announcement.
The existing event 702, its confirmed times and partial line-up are preserved.

The 1875x2500 JPEG original was preserved via the configured private AgentUp
with conditional creation and complete byte-for-byte readback. Original SHA-256:
`987a54b6e7aef4992b283fbdc44a379a9069a297e0f1b8bb26a248afb5ed1772`.
ImageMagick generated separate complete-frame lossless WebP derivatives at
1080x1440 and 360x480, without cropping or replacing the original. The detail
page credits the image source separately from the event information source.
No private media URL, signed CDN URL or configuration value is published.

The operator explicitly authorized the three observed Instagram image hosts
for this scoped intake. This does not change the canonical whitelist or
authorize future unattended collection. Tusa and Rave am Ring date conflicts
remain unresolved; no artwork from an earlier edition is assigned to them.

## Local image reconciliation, 15 December 2026

Reviewed 84 publicly visible Bollwerk feed posts back to November and indexed
thirteen existing reviewed local sources on ChaosFrame (twelve originals
and one approved website derivative). Preserved preview images
as previews and grouped them by exact edition; a preview or reel cover is not
a full-size event original. The private catalogue records 55 exact-edition
associations, five multi-event overviews, six historical/source-only editions,
four weekly covers and fourteen images without enough exact-date evidence.
These are image associations, not new website event records. No complete
546-post account archive or automatic synchronization is claimed.

Added the organizer's full-size Feiern wie Früher poster to the existing
club-calendar-2027-04-30 event. The original shows Bollwerk, 30 April 2027 and
18–23, and the operator explicitly confirmed the correction from 19 to 18.
The full-frame 1080x1350 poster and 360x450 thumbnail derive from a conditionally
staged and byte-verified AgentUp original. Original public source:
https://www.instagram.com/feiern_wie_frueher_nur_frueher/p/Dgc-y6mkXnt/

Existing artwork, event identities and the withdrawn 16 December Dart Night
remain unchanged. Do not assign HouseWerk's 3 December panel to 7 January,
GRLS GRL's 18 December anniversary to 16 January, or SLUTHOUSE's 19 December
premiere to 26 February. Tusa's visible 12 December and 21 November editions
are distinct from the pending Christmas booking. Rave am Ring posters for
25 November and 2 December do not verify the 30 December booking.
