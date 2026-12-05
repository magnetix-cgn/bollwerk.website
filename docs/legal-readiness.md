# Legal publishing readiness

Draft implementation, 5 December 2026. No legal sign-off or website deployment.
Source task: https://github.com/magnetix-cgn/bollwerk.website/issues/3
Global Flight ID: `34977ef3-22cd-4c0c-93a8-4ef3f6197ed8`.

## Source and version mismatch

The operator supplied the originating shared conversation. Its rendered content
contains AGB v1.0, December 2026, with sections 1–15. The subsequent handover
requests AGB v1.1 with 16 sections. That complete revision is not present in the
available source. Preserve the 15 available sections and request the intended
revision; do not invent section 16. The draft's first section identifies the
operator supplied by the user. No contractual policy has been legally approved.

The privacy source is v1.1, 5 December 2026, with 25 sections. All headings,
guest-face blurring and no blanket photography consent are preserved. Draft
annotations distinguish inspected website behavior from unverified club systems.
The scope is limited to the requested new website rather than asserting that
the uninspected old domain has been reviewed. The original conversation and raw
browser evidence remain outside Git in private skill output.

## Verified preparation

- HTKI Rules v1.45 and domain whitelist v85 were retrieved over verified HTTPS.
- Picologic's current published imprint confirms Weyertal 5, 50937 Köln,
  Thiemo Komischke, Amtsgericht Koblenz HRB 25213, VAT ID DE306762774,
  info@picologic.de and 0221 66942877: https://picologic.de/impressum.
- The club operator name is explicitly supplied by the operator. Its director
  and register fields remain source-draft values pending confirmation.
- Own frontend code contains no analytics/marketing library or local storage
  writes. Language selection uses the query string. Despite the array session
  driver, observed responses set XSRF-TOKEN and bollwerk_preview cookies with a
  two-hour Max-Age, Secure and SameSite=Lax; the session cookie is HttpOnly.
  Their necessity remains part of legal review. Cookie values were not retained.
  This is not an audit of external providers.
- KVB and OpenStreetMap load in directions frames without a consent gate;
  Google Maps and social profiles are external links. Videos use this website
  and Eventhacker media with intentional playback. There is no contact form.
- Inspected Apache defaults rotate daily and retain 14 rotated files. This is
  not proof of an effective site-specific maximum retention or backup deletion.

## Required before release

Obtain the complete intended AGB revision, confirmed club contact/privacy email,
company director/register verification, consumer dispute-resolution position,
actual admission/consumption-card policies, DPO and surveillance status,
ticket/payment providers, media retention and publication channels. Confirm the
contractual host, effective logs/backups retention, controller/processor roles,
applicable DPA and legal basis for direct external integrations. Review authority
contact data and external privacy links against approved primary sources and
the domain whitelist. Source links outside the current whitelist were not
retrieved. The old website was neither accessed nor changed.

Resolve the remaining placeholders and annotations in the privacy/terms source,
obtain recorded legal sign-off and revision-bound flight clearance, and update
the source status only for the actual approved documents. Planned Wallet, Depot,
Live and newsletter services are not represented as active website features.

`php scripts/check-legal-release.php` deliberately exits 1 while incomplete.
The existing deployment entry point runs this gate before any remote mutation.
Passing ordinary regression tests does not clear legal release. Use the existing
reviewed, guarded Git and dedicated deployment workflow after every gate passes.

## MCP and flight state

The requested UUID and pushback plan are durably registered on the existing
issue. Primary MCP tools/list returned 401/missing_mcp_token. The sole discovered
credential is scoped to an unrelated mission and was not used. No authenticated
Bollwerk MCP registration, dispatch ID or worker ACK is evidenced. This local
preparation and GitHub registration must not be reported as an MCP ACK. The
flight remains HOLDING SHORT; no dispatch-based NORDO timer has started.
