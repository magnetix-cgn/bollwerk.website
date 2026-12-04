# Bollwerk website issue 3 - populated preview

Loadsheet version 1.0 - 4 December 2026

Source task: https://github.com/magnetix-cgn/bollwerk.website/issues/3

## Request

Create the new website preview and populate it as far as verified sources allow.
The confirmed planned preview address is https://bollwerk.eventhacker.de/.

## Delivered

Independent Laravel application; responsive homepage, searchable programme,
individual events, club introduction, hire information, contact and directions.
Official logo supplied through AgentUp. Seven unique upcoming events from the
published EventRadar result; date-only entries and the next-day PsyNight end
are preserved. Two announcements of the same PsyNight edition display once.
No unpublished events, private sources or third-party database were copied.

## State and release boundary

Implementation exists locally. Deployment and public HTTPS verification remain
pending; do not treat the planned URL as a working preview. The current data
is a reviewed snapshot, not an automatic synchronization claim. Legal pages
explicitly state that operator and privacy information is pending review.

## Verification

44 application checks passed, including venue isolation, duplicate handling,
unknown start times, overnight end/archive transitions, cancellation labels,
search escaping, route responses and preview indexing headers. 17 HTTP checks
passed for pages/assets and protected non-public paths. 25 browser checks
passed across 390, 768 and 1440 pixel widths, including native search submission.
Mobile navigation opens and closes with Escape. Desktop and mobile screenshots
were reviewed. Composer validation, JavaScript syntax, compiled views/routes
and whitespace checks passed. These checks do not prove public deployment.

## Remaining work

Confirm hosting destination and approve the new isolated release mechanism;
verify authoritative DNS, TLS and preview access. Supply the private WXR source
through the authorized transfer and resolve source-domain whitelist coverage.
Confirm legal/contact details and media rights before normal public operation.
Complete the upstream calendar refresh interface before claiming live sync.

## Publication

Map Loadsheet publication is pending until its release and exact public page
are independently verified. Local preparation is not publication evidence.
