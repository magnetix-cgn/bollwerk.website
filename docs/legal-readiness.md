# Legal publishing readiness

Contact-form observation update, 5 December 2026: the operator subsequently
requested a working contact form and confirmed its two recipients. The feature
and actual Localmail audit-copy behavior are documented in `docs/contact-form.md`
and disclosed next to the form. Earlier observations below about the absence of
a website contact form describe the previous inspected release. This addition
preserves the approved legal document bytes and all independent final gates.

Editorial draft v1.2, 5 December 2026. Operator-reviewed preview publication authorized; final legal sign-off remains separate.
Source task: https://github.com/magnetix-cgn/bollwerk.website/issues/3
Global Flight ID: `34977ef3-22cd-4c0c-93a8-4ef3f6197ed8`.
Review: https://github.com/magnetix-cgn/bollwerk.website/pull/27

## Editorial completion

The operator explicitly instructed Codex to formulate the missing wording
independently. The missing-source gate is therefore resolved for drafting:
AGB sections 1–15 originate in v1.0; section 14 is now fully drafted, and the
new section 16 covers contract language, access/storage of the terms,
individual agreements and prospective changes. No purported source section was
invented or attributed to the original conversation. Both documents now carry
the separate authored revision v1.2, dated 5 December 2026. AGB has 16 sections;
privacy retains all 25 numbered sections and both guest-face protection clauses.

The proposed section 14 declines voluntary consumer arbitration while preserving
mandatory participation and the information duty after an unresolved dispute.
This is a proposed operator policy, not evidence of its existing decision.
The contract-language and pre-contract provision clauses likewise need acceptance
and implementation in the actual contracting process.

The privacy draft replaces editorial brackets with drafted wording for postal
club privacy contact, technical contact through the verified website operator,
controller/processor limits, log retention criteria, external ticket processing,
raw-media deletion and publication criteria, third-country safeguards and DPO
contact rights. No club email, host contract, specific log/media deletion period,
DPO appointment or existing DPA was fabricated. Planned digital services are not
represented as operational. The old website is outside the release.

## Primary legal references checked

The draft is informed by the current official provisions below. These references
support the wording; they are not legal approval or an operational audit.

- AGB inclusion and individual agreement priority:
  https://www.gesetze-im-internet.de/bgb/__305.html
- Transparent and fair terms:
  https://www.gesetze-im-internet.de/bgb/__307.html
- Consumer arbitration information and unresolved-dispute notice:
  https://www.gesetze-im-internet.de/vsbg/__36.html
  https://www.gesetze-im-internet.de/vsbg/__37.html
- GDPR information, storage limitation, processors and DPO communication:
  https://eur-lex.europa.eu/legal-content/DE/TXT/?uri=CELEX%3A32016R0679

## Verified technical and contact facts

Current HTKI Rules v1.45 and whitelist v85 were retrieved over verified HTTPS
and are unchanged from the preceding preparation. Picologic's published imprint
confirmed its postal address, director, register, VAT ID, email and telephone:
https://picologic.de/impressum.

The club operator name is explicitly supplied by the user. The director and
register details remain attributed source-draft values pending confirmation.
No unapproved company-information source or old official domain was accessed.

Own frontend code contains no analytics/marketing library or local storage
writes. Language selection uses the query string. Despite the array session
driver, observed responses set XSRF-TOKEN and bollwerk_preview cookies with a
two-hour Max-Age, Secure and SameSite=Lax; the latter is HttpOnly. Cookie values
were not retained. KVB and OpenStreetMap load in directions frames without an
upstream consent control. Google Maps and social profiles are external links.
Videos use same-origin and existing Eventhacker media with intentional playback.
There is no website ticket checkout or contact form in the inspected code.

Inspected Apache defaults rotate daily and retain 14 rotated files. This is
not a verified site-specific maximum retention or backup deletion schedule.
Those technical observations do not establish compliance by external providers.

## Independent business and release gates

Eight explicit confirmation categories remain false in `config/legal.php`:
club identity, club contacts, contractual hosting/retention, controller/processor
and DPA arrangement, external-integration legal basis, ticket/payment systems,
media/DPO/surveillance facts and actual AGB operational policies. Confirming the
text's authorship or removing a bracket does not satisfy those gates.

The verified club email needed for the imprint is still absent. A postal rights
contact is drafted without inventing a mailbox. The DPO paragraph describes the
legal contact right but does not assert that a DPO exists or supply fabricated
contact details. If one is appointed, its required contact details must be
included. Similarly, hosting, ticket/payment recipients, exact data retention,
actual media channels and controller allocation still require factual review.

`php scripts/check-legal-release.php` (final mode) deliberately exits 1 while any confirmation,
recorded legal sign-off, required contact, complete numbered document or approved
revision is missing. The existing deployment entry point runs this gate before
any remote mutation. Ordinary tests or editorial completion cannot clear it.
Continue only through reviewed guarded Git and the dedicated deployment workflow;
verify all three exact HTTPS routes before declaring legal publication complete.

## Flight and MCP

Reuse the registered UUID and existing source issue. The operator's new instruction
authorizes the editorial additions. It supplies neither an authenticated MCP
connection nor missing operational facts or legal sign-off. The previously
verified endpoint returned 401/missing_mcp_token; no Bollwerk MCP registration,
dispatch ID or worker ACK is claimed. No dispatch-based NORDO deadline has started.
The local source conversation, raw browser evidence and runtime files stay out
of Git. Current-main awareness, translations, city naming and price notices are
preserved in the review branch.


## Operator-reviewed preview release

On 5 December 2026 the operator stated that the plans had been checked and
instructed publication on the preview site. This authorizes the reviewed draft
v1.2 from commit 3ae733071e049b8e85cc700c09658d0d1cedfc34 exclusively on
https://bollwerk.eventhacker.de/. It does not attest unconfirmed operating facts
or grant final legal approval. The document source files remain unchanged.

The release workflow now has an explicit `--legal-preview` mode. It requires a
recorded operator reference, the exact version, the exact preview hostname,
nonindexable preview configuration and matching SHA-256 values for both reviewed
documents. The default final gate still rejects the missing factual confirmations,
contacts and final sign-off. The deployed pages visibly identify the preview draft
and outstanding final confirmation. No alternative host or official-domain cutover
is permitted. Changed document bytes require a new recorded preview review.

Local validation covers valid preview acceptance and rejection of an alternative
hostname, changed document bytes, indexable configuration and missing operator
reference. The final gate remains a tested nonzero refusal. The exact deployed
release, browser and HTTPS evidence are recorded in the source issue and Loadsheet.
