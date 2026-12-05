# Page narration

The optional telephone player reads a complete, source-matched page recording.
It uses local immutable MP3 assets, native controls, a telephone play/pause button,
stop, seeking and an accessible error status. It never autoplays or requests a
microphone. Videos and narration pause one another. Native audio controls and
the full download URL remain usable without JavaScript.

`config/narration.php` contains the reviewed recording map by locale and exact
route path. Empty entries deliberately produce no player. A record requires
`src`, `sha256` and `source_sha256`. Its address must be
`/assets/audio/<sha256>.mp3`. The corresponding public release file must exist.
Source/reference recordings and private delivery receipts never belong in Git.
Coverage includes every regular HTML page, the drinks menu, legal pages, every
current or archived event detail and a separate programme archive recording.
The export discovers static GET routes from Laravel and event IDs from the
complete reviewed catalog, so coverage does not depend on a hand-maintained
page list. Embedded maps/departure monitors and machine endpoints have no
main page content and are excluded from prerecorded speech.

Export the current texts from the application root:

```sh
php scripts/export-narration.php > /absolute/private/output/pages.json
php tests/narration.php
php tests/verify.php
```

The extractor keeps headings, paragraphs, lists, technical inventory, addresses
and reviewed event dates. It omits navigation, forms, carousel/video controls,
raw destination URLs, hidden decoration, the player itself and live embedded
departures/maps. Narration does not establish a current departure prediction or
an updated event snapshot. Search responses never reuse an unfiltered programme
recording. The archive uses its own `?ansicht=archiv` entry.
Changing the extracted page content invalidates its audio;
the player disappears until a matching recording is released.

The requested German voice is the existing local Gaby reference-based synthesis.
Other-language and dialect recordings require their own pronunciation review.
Kölsch is not established by using a German model, and a Dutch automatic-language
sample is not evidence of supported native Dutch speech. Do not silently replace
Gaby with a different German speaker. Every recording is labelled as AI-generated.

Before adding an entry, decode the complete source and MP3, inspect durations
and levels, back-transcribe the complete recording, review flagged wording and
important proper names, and preserve the source/model/reference hashes privately.
Deliver the exact MP3 through configured Nextcloud AgentUp and verify a complete
byte/hash readback before importing the public release asset. Update only reviewed
entries and use the existing guarded Git, review and exact-release deployment.
Verify actual playback, MIME type, byte ranges, content hashes and mobile layout
at the public page before reporting it live. A prepared player or successful
calculation alone is not a deployed narration feature.

## Available release recordings

The initial available-audio release contains German Gaby narrations for the club
and venue-hire pages. English has short private evaluation samples only; no
complete English page recording is available for this release. Empty language
entries produce no empty player. Other German recordings retain their existing
review or source-refresh requirements.

Only the accepted, content-addressed public MP3 derivatives are website release
assets. Source WAVs, voice references, work files, transcripts and private
delivery receipts remain outside Git. Before updating a mapping, repeat full-file
decode and transcription checks, exact source comparison and AgentUp readback.
The club recording spells out the existing address numbers for speech while
keeping the page source and its source hash unchanged.
