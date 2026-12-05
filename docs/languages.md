# Website languages

The existing Laravel JSON translator serves German (default), English, Russian,
Spanish, Dutch, Polish and a readable Cologne Kölsch edition. The language selector is above
the header and remains available outside the mobile menu. It uses a native GET
form and a submit button; JavaScript additionally submits a changed selection.

The allowlisted `lang` query parameter selects `de`, `en`, `ru`, `es`, `nl`, `pl` or `ksh`.
Unsupported and array values fall back to German. `Content-Language` and the
HTML language attribute match the selected edition. Internal page links preserve
the parameter before URL fragments. Search and archive filters survive a language
change. There is no new language cookie or runtime translation-provider call.

Reviewed translation strings are committed under `lang/`. Event names, artist
credits, equipment models, addresses and original event artwork remain source
data. Event descriptions and interface text are translated. Dates retain the
Europe/Berlin timezone; Kölsch uses the German calendar formatter. The external
KVB display and linked fire-safety documents remain German and are identified
as such. The pending legal pages remain pending in every edition.

All visitor-facing website copy uses informal singular address consistently,
including headings, buttons, forms, search feedback, event notices and SEO
descriptions. This convention applies to every current and future edition:

- German: `du`/`dein`, never formal visitor address with `Sie`/`Ihr`.
- English: direct, conversational `you`/`your`.
- Russian: `ты`/`твой` and singular imperatives, never formal `вы`/`ваш`.
- Spanish: `tú`/`tu` and matching singular verb forms, never `usted`.
- Dutch: `je`/`jij`/`jouw`, never formal `u`/`uw`.
- Polish: `ty`/`twój` and singular imperatives, never formal `Pan`/`Pani`/`Państwo`.
- Kölsch: the informal singular forms appropriate to the dialect.

Neutral interface labels and third-person references remain grammatically
appropriate; do not mistake them for formal visitor address. Check the actual
rendered edition as well as its translation file when reviewing the convention.

Dutch visitor copy uses the Dutch city name `Keulen`, including `Bollwerk Keulen`,
addresses, map labels, accessible names, page titles and structured data. Street
names, postcodes, coordinates, source URLs and authentic logo/poster artwork
remain unchanged; the external German KVB widget keeps its source station name.

Dutch copy uses informal singular `je`/`jouw` and Netherlands social metadata
(`nl_NL`). Its dates remain in Europe/Berlin. The selector, navigation, search,
event descriptions, technical inventory, legal placeholders and SEO copy are
included; external German material remains identified as German.

Russian visitor-facing copy consistently uses informal singular address
(`ты`, `твой` and singular imperatives), including headings, interface labels,
search feedback, event notices and SEO descriptions. Preserve this address
when adding or revising translations; do not switch to formal `вы`/`ваш`.

When changing public copy or the reviewed event snapshot, update the corresponding
strings in all six translated JSON files and review names, times, quantities,
placeholders and uncertainty. Existing content is translated at render time from
these local files; new source text is not automatically sent to a provider.
Run `php tests/verify.php`, compile views and inspect long translated labels at
mobile and desktop widths before the normal guarded release.

## Studio editing

The protected editor at https://studio.eventhacker.de/translations/?project=bollwerk
supports the published catalog in two selectable columns. It stores overrides
separately from these committed JSON files and preserves the other languages
when one language is edited. Source identifiers remain stable. The existing
local JSON translations remain the fallback.

The website reads its project-specific Studio snapshot through bounded loopback
requests and a ten-second file cache. A failed read retains the last successful
snapshot for up to thirty days, then falls back to local source. Runtime values
feed the existing Laravel JSON translator and placeholder replacement. HTML
remains escaped by the existing templates and structured-data serialization.
No database, account grant or shared writable directory was added.

The editor's OpenAI button produces drafts for the selected visible blocks;
only saving publishes them. Review meaning, names, times and placeholders before
saving. CLI release checks continue to test committed copy independently of
editor changes; `php tests/studio-translations.php` separately checks runtime
locale isolation, caching and outage fallback. Production public-browser checks
remain necessary after the existing guarded deployment workflow.

The Studio catalog also prepares individual passages from all pages as editorial
working translations. The website requests the bounded `scope=website` snapshot,
which includes only existing website-bound field IDs and saved overrides.
Working-copy-only passages, including unapproved translated policy text, stay in
Studio for correction. The middleware also rejects a working-copy flag if an
older or unexpected response contains it. Existing local dictionaries and the
last-good cache remain the fallback.
