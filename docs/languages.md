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
