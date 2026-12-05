# Drinks menu

Price basis confirmed and publication approved by the operator on 5 December
2026 for correction/review on the existing website preview.

The `/getraenke` page reuses the site's seven language editions. Its 63 menu
positions are stored once in `config/drinks.php`, with prices in integer cents.
Categories, descriptions, generic drink names and metadata use the existing
JSON translation dictionaries. Brand names remain recognizable. The page
includes the extra-shot surcharge and spirit-bucket mixer conditions.

The transcription was visually checked against the two existing Bollwerk
print cards (local copies dated August 2026). The later documented November
price correction sets BummsSchorle and Weinschorle to five euros each. The
operator confirmed using the remaining card prices with those two corrections
and explicitly approved publication for review on 5 December 2026.
The original cards are retained privately; no outdated PDF is offered for
download or copied into the public repository.

The route is included in navigation, reciprocal language alternatives and the
sitemap. Preview indexing restrictions remain in effect. Run
`php tests/verify.php` to verify all editions, source-transcribed price values,
locale-preserving navigation, surcharges and existing SEO/security behavior.
Use the established guarded review and exact-release deployment, then verify
every live edition and update the task Loadsheet. Later price corrections must
update this shared source and retain consistent values in every edition.
