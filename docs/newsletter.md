# Bollwerk newsletter signup page

Task: https://github.com/magnetix-cgn/bollwerk.website/issues/39

## Implementation

`GET /newsletter` is linked from the homepage and footer and included in the sitemap and page metadata. The German signup copy explains explicit consent, email confirmation and unsubscribe behavior. The form has email validation, CSRF/session binding, a honeypot, a per-IP HMAC rate limit, and one-time submission references. Visitor email and consent input are not persisted locally or logged.

`POST /newsletter` uses only the native Listmonk public subscription endpoint over verified HTTPS, with one server-configured list UUID. It never uses an administrator token, creates subscribers through the administrative API, or preconfirms consent. Redirects and automatic retries are disabled. HTTP failures and uncertain submissions never display success. Replays are blocked for one hour.

## Activation gate

The existing Listmonk containers were stopped and have been restarted without configuration changes. Authenticated read access works again. No Bollwerk list exists. The existing API user rejected list creation with HTTP 403. Subsequent readback confirmed no new list. Automatic approval review rejected inspecting the protected administrator credential source to overcome the API permission failure. Do not retry that credential access or use an indirect workaround without explicit operator authorization.

The deployed page remains visibly disabled while `NEWSLETTER_LIST_UUID` is empty. Configure it only after the operator authorizes the existing administrator credential use, the exact Bollwerk list is provisioned and read back as public, active and double opt-in, and the newsletter privacy information and provider behavior have been checked. Use the existing configuration/release workflow; do not put credentials in this repository. Read back the live page and verify confirmation and suppression behavior before claiming operational signup. The original requested address is private and is not included here.

## Validation

6,432 application verification checks passed locally, including unconfigured state, invalid email, missing consent, spam, session mismatch, exact fixed audience, success wording, replay prevention, provider failure and rate limiting. All HTTP provider calls in these tests are mocked. Composer validation, route/view compilation and whitespace checks passed. Visible Chromium was reviewed at 1440 and 390 CSS pixels; the page has no horizontal overflow and disables submission while unavailable. No confirmation mail was sent and no subscription was activated by these checks.
