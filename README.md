# Bollwerk Cologne Website

**Status:** Populated Laravel preview deployed and HTTPS/browser-verified on 4 December 2026.  
**Temporary preview/launch domain:** `https://bollwerk.eventhacker.de/`  
**Existing production website:** `https://bollwerk.cologne/` (leave unchanged until a separate migration approval).  
**Stack:** Standalone Laravel application.  
**Repository:** https://github.com/magnetix-cgn/bollwerk.website

## Current preview

The preview contains a responsive homepage, searchable programme with seven
unique upcoming events, event detail pages, club introduction, hire information,
contact/directions and clearly marked pending legal pages. The official logo
comes from the configured AgentUp. The hero uses original CSS artwork pending
verification of the old homepage video. No production website has been changed.

```sh
composer install --no-dev --prefer-dist --no-interaction
cp .env.example .env
php artisan key:generate
php tests/verify.php
php artisan serve --host=127.0.0.1 --port=8033
```

Open http://127.0.0.1:8033/ on the same machine. No database or migrations are
required for this reviewed preview. `resources/content/events.json` is a dated
public-source snapshot; continuous Eventhacker synchronization is not installed.
Legal operator, privacy, direct contact information, old WXR import and media
review remain pending. The preview is live at https://bollwerk.eventhacker.de/;
do not treat the original MVP checklist as completed.

Source and rights inventory: `docs/content-sources.md`. Proposed isolated
deployment and rollback: `docs/deployment.md`. Loadsheet:
`docs/loadsheets/bollwerk-website-3.md`. The operator approved the dedicated
preview hosting and DNS/TLS setup. Normal final-site acceptance still requires
the remaining legal, contact, source-import, media and synchronization work.

## Mission

Build a new, maintainable Bollwerk Cologne website in Laravel, using the **structured content** from the old WordPress export as an input rather than copying the old theme, plugins, database or page builder. Integrate a Bollwerk-only view of the **Eventhacker event calendar**, including the approved current event dates. Preserve the current homepage background video initially, subject to a source and rights check.

This repository was empty at handover. The original specification below remains
the full MVP target. The current preview described above implements part of it;
it is not proof of a configured host or deployed website.

## Content sources and precedence

1. **Old-site WordPress WXR export:** `bollwerk.WordPress.2026-09-09.xml`, generated 2026-09-09, has been located in the owner's ChatGPT files. It includes pages, `tribe_events` entries, metadata and attachment URLs. It is *not* a complete site or media backup. Worker must obtain the file via an approved private transfer before parsing. **Do not commit the raw export to this public repository**: review it for personal data, embedded keys and third-party content first.
2. **Current existing site:** https://bollwerk.cologne/ — inspect live structure, navigation, brand, background video, media sources, and provenance. Do not modify it.
3. **Eventhacker calendar:** https://github.com/magnetix-cgn/eventhacker-website — inventory actual Laravel event model, administration, publishing rules, API and venue identifiers before reuse. Current approved dates take precedence over old WXR historical events.
4. **Bollwerk social media editorial conventions:** https://github.com/magnetix-cgn/venue.bollwerk-social.media — use for event required fields and publication checks.

Missing/contradictory records should be reported for editorial review, not silently invented. Import only published, approved material. Preserve original attribution and media licenses.

## MVP pages

- Homepage: official Bollwerk branding, hero section with muted background video, a static poster fallback, concise venue introduction, next events, and booking/contact CTA.
- Events calendar: Bollwerk-scoped upcoming and archived listings, individual event detail pages, artwork, lineup, doors/start/end times, venue, ticket/official source link, and status; all times displayed in `Europe/Berlin`.
- About / venue / club and private or corporate event hire, rebuilt from reviewed structured data.
- Contact plus verified imprint and privacy pages. Do not guess the legal operator or publish unreviewed legal text.
- Responsive navigation, SEO metadata, sitemap, accessible media and page performance.

## Calendar integration design

**Avoid a drifting second source of truth.** Prefer an authenticated read-only server-side Eventhacker API or a shared, versioned import interface when available. If no secure interface exists, implement an idempotent import/sync job from the approved Eventhacker calendar, with:

- stable external IDs, deduplication and an explicit source field;
- only approved/published Bollwerk venue events (no unrelated Eventhacker events);
- change and cancellation propagation, deterministic handling of time zones and DST;
- provenance and last-synced timestamp, failure reporting and cache fallback;
- no public exposure of credentials or unpublished events.

Do **not** directly copy the Eventhacker production database, couple app databases or create an unsanctioned privileged connection. Old WordPress `tribe_events` data is historical source material, not automatically current.

## Background video

Worker must inspect https://bollwerk.cologne/ and identify the **specific video actually loaded as the homepage background** (network/media source or page builder configuration). Download the exact asset only where access and reuse are authorized. Record source URL, filename, rights/credit, checksum, codec, resolution, duration and size. Do not confuse historical event promo MP4 attachments in the export with the current homepage video.

Use a local production asset or approved managed media storage. Optimize for web: compressed MP4 (H.264-compatible baseline), poster image, `autoplay muted loop playsinline`, no mandatory audio, reduced-motion / low-bandwidth fallback, mobile performance and lazy loading where feasible. A newer internally recorded video is a **later replacement option**, not MVP scope.

## Deployment architecture (target, not yet verified)

- Standalone Laravel app with independently managed `APP_KEY`, database credentials, cache, queue (if required), storage and backups; no secrets in Git, issue comments or reports.
- Deploy on an **approved host** after inventorying existing Eventhacker/AI-server hosting conventions, permissions, PHP/Composer versions, database, DNS ownership, TLS and routing. Do not assume the AI server or Edge server is the application host.
- Dedicated Apache/Nginx vHost / reverse proxy for `bollwerk.eventhacker.de`, `DocumentRoot` pointing only to Laravel `public/`, HTTPS certificate, headers, appropriate file ownership and writable Laravel runtime directories.
- Composer lockfile, repeatable deployment script, `.env.example`, migrations, build assets, health endpoint and monitored logs; explicit smoke test and backup/rollback.
- Keep the production site `bollwerk.cologne` and other Eventhacker vHosts/services untouched.
- No production deployment or public domain switch without the agreed release gate. Make code and PR reviewable first.

## Delivery sequence

1. **Preflight:** verify repo and target infrastructure; inspect WordPress WXR privately, Eventhacker calendar interface and original homepage video; enumerate blockers.
2. **Build:** create Laravel skeleton, pages, UI, import transformer and event integration; add fixtures, tests and documentation.
3. **Review:** PR with architecture notes, screenshots, copyright/source audit, import reconciliation, tests and a deployment plan.
4. **Preview release:** once approved, configure DNS/TLS/host, back up, deploy to `bollwerk.eventhacker.de`, perform smoke/security/accessibility checks and record rollback.
5. **Later official migration:** separately approved cutover to desired final domain, with canonical URL and SEO 301 mapping, analytics verification and rollback.

## Acceptance criteria

- [ ] App builds/tests reproducibly; documented host and rollback.
- [ ] Approved old-site structured content migrated without WordPress runtime.
- [ ] Event calendar renders correct approved Bollwerk events; no duplication or stale dates.
- [ ] Correct original homepage background video verified and displayed with fallback and reuse authorization.
- [ ] Official Bollwerk logos, mobile layout, performance and accessibility checked.
- [ ] Imprint, privacy, rights and source credits reviewed before public publication.
- [ ] Isolated environment/secrets, HTTPS, healthcheck, smoke tests and backups verified.
- [ ] Proof of deployment includes public HTTPS test, commit SHA, test results and rollback instructions.
- [ ] No changes to `bollwerk.cologne` until separately authorized.

## Related tasks

- Existing separate backlog for a Tom Lane imprint photo credit: https://github.com/magnetix-cgn/bollwerk.website/issues/2 — preserve its **backlog / separately authorized** status.
- Handover: see the new implementation issue in this repository.

## Operating rules

Work in a feature branch / pull request where practical. Report `NORMAL`, `PAN PAN` (blocker), or `MAYDAY` (serious incident), with exact evidence. Update the central XvX/flight log if the dispatcher has provided a flight ID. Never mark the website "online" without live DNS/TLS/HTTP evidence.
