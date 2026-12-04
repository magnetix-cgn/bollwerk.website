# Bollwerk website issue 3 - populated preview

Loadsheet version 1.1 - 4 December 2026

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

The populated preview is deployed at https://bollwerk.eventhacker.de/ and has
passed valid-TLS HTTP and normal-DNS public browser checks. The current data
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

After the operator approved isolated AI-server hosting and the exact DNS
correction, the committed deployment workflow created the dedicated app.
The separate existing hosting workflow installed Apache/TLS and renewal.
14 HTTPS checks passed, including expected content and assets matching the
tested local bytes. A normal-DNS browser readback confirmed the actual public
hostname and secure context. Local DNS caches may retain the former address.

## Remaining work

The hosting destination and isolated release mechanism are approved and active.
Supply the private WXR source
through the authorized transfer and resolve source-domain whitelist coverage.
Confirm legal/contact details and media rights before normal public operation.
Complete the upstream calendar refresh interface before claiming live sync.

## Publication

Map Loadsheet publication is pending until its release and exact public page
are independently verified. Local preparation is not publication evidence.
