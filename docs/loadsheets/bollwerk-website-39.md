# Bollwerk newsletter page — issue 39

Version: 1.0 — 13 December 2026

Task: https://github.com/magnetix-cgn/bollwerk.website/issues/39

## Request and delivery

Add a dedicated Bollwerk newsletter signup page to the existing website. The page includes an email field, explicit consent and an explanation of the confirmation and unsubscribe flow. Homepage and footer links, metadata and sitemap discovery are included. Form handling validates input, limits abusive requests and prevents automatic duplicate submissions.

## Verification and release state

The implementation passed 6,432 local application checks and visible Chromium checks at 1440 and 390 CSS pixels. Provider interactions were simulated; these checks do not prove email delivery or active subscriptions. Deployment and public verification are pending at this source revision.

## Remaining activation

The signup controls remain visibly disabled because the separate Bollwerk list has not yet been provisioned and verified. Existing API permissions are insufficient for list creation; an independent approval gate remains. No newsletter was sent and no recipient was subscribed. Do not mark the task complete until the verified list is connected and the confirmation flow passes its live acceptance checks.
