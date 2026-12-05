# Multilingual SEO

The existing German, English, Russian, Spanish, Dutch, Polish and Kölsch editions use the
same route paths with the existing `lang` query parameter. German canonical
URLs omit the parameter. Each content page renders a specific localized title,
description, self-canonical URL, reciprocal language alternates and a German
x-default. Canonical URLs use the fixed reviewed application origin, never an
incoming Host header, tracking parameter, search query or fragment.

Open Graph and large-image social card metadata use the same localized copy.
Event pages use their own reviewed original poster and include the actual event
name and date. Original artist and event names are not machine-translated.
Kölsch uses its BCP 47 content/language identifier `ksh`; platform support varies.
Open Graph uses the German regional locale for that edition. Metadata does not
guarantee crawler support, search indexing, rankings or rich-result eligibility.

## Structured content

Server-rendered JSON-LD describes the reviewed venue, actual localized page,
breadcrumbs, displayed event lists and individual MusicEvent pages. A date-only
source stays date-only. Unknown end times, ticket prices, organizer identities
and performer entity types are omitted. Known overnight ends retain their
Europe/Berlin offset. Scheduled, cancelled and postponed states remain distinct.

The four artist lists are transcribed only from the already reviewed event
snapshot descriptions (event IDs 1, 314, 315 and 316). They are visible on the
programme and detail pages in every edition. This is not a new artist booking,
source refresh, complete running order or automatic calendar synchronization.
The existing source links and snapshot date remain visible. Artist names also
remain in the localized structured event description; no unverified Person or
Organization classifications are invented merely to populate performer markup.

JSON encoding escapes HTML-sensitive characters. CSP allows only the exact
server-generated JSON-LD payload by its SHA-256 hash; it does not allow general
inline scripts. Existing map and timetable policies remain separate.

## Sitemap and launch gate

`/sitemap.xml` contains all eight content routes and seven deduplicated event
pages in all seven editions (105 unique canonical URLs at this snapshot). Each
entry supplies the matching language alternates. Pending legal, utility, filter,
search and error routes are excluded. There are no fabricated last-modified
values or automatic search-engine submissions.

`config/seo.php` deliberately keeps `indexable` false for the existing preview.
The dynamic `/robots.txt` then retains `Disallow: /`, and both HTTP and HTML keep
the existing noindex policy. Indexing is a separate operator-approved launch step. An approved later launch
must change that flag through the normal guarded release workflow. The launch branch of the
policy allows content indexing and advertises the sitemap, while pending legal,
utility, error and filter pages stay noindex. No live search-engine release is
claimed while the preview gate remains enabled.

## Validation

Run `php tests/verify.php` for route, language, canonical, alternate, social,
JSON-LD, CSP-hash, date precision, cancellation, safe serialization, host
isolation, XML sitemap and indexing-gate checks. Visible browser verification
also checks actual language changes, programme-to-event navigation, visible
lineups and narrow layouts. Native iPhone Safari and external rich-result or
search-console services are separate checks; they are not implied by Chromium
or local schema validation.
