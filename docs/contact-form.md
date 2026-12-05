# Contact form

The operator requested a contact form on `/kontakt` and confirmed
`magnetix@eventhacker.de` and `info@bollwerk-club.de` as its recipients on
5 December 2026. Reuse website issue 3. Publication stays limited to the approved
preview; this feature does not approve any outstanding legal facts or DPO/AVV.

The form submits name, email, subject and message to the same-origin POST route.
It uses Laravel CSRF protection, encrypted file sessions, server validation,
a honeypot, a five-attempt/ten-minute limit and an atomic one-hour submission
claim. Only fixed configured recipients and sender are used. Visitor email is
Reply-To, never the sender. No attachments or automatic visitor reply are sent.
The form and errors are translated in all seven site languages.

`ContactMailer` passes a bounded JSON payload through stdin to
`scripts/send-contact.py` using the existing XvX virtualenv. The adapter calls
the existing Localmail skill's `send_mail` function. It neither installs another
mail service nor reads mail credentials. The existing skill adds its standard
audit copy to `ceo@htki.de`; the form discloses this alongside the purpose and
link to privacy section 8. The general privacy document's exact approved bytes
are preserved; final factual/legal release gates remain separate.

The established runtime on the application host is
`/home/magnetix/projects/xvx/skills-available/localmail/agent.py`, with interpreter
`/home/magnetix/projects/xvx/xvx-venv/bin/python`. `config/contact.php` permits an
operator-configured XvX root without accepting a path from website visitors.
The service identity was verified to read and run the existing skill, and its
dry run confirmed both recipients and the inherited audit recipient. Runtime
readiness is independent of test mocks. No existing skill permissions, source,
credentials or audit-copy settings are changed by this website release.

Successful submission means acceptance by the mail transport, not inbox delivery.
The UI reports this precisely. A failure or timeout never triggers an automatic
retry, and the same submission claim cannot send twice. The direct email links
remain available. Do not retry an uncertain real submission without checking
its reference, application result and MTA evidence.

Visitor content is used in memory and the outgoing mail. It is not stored in
the website's session, cache, database or application logs. Invalid fields are
returned escaped in the response rather than flashed to a persistent session.
Sessions contain CSRF/submission metadata; rate keys use an HMAC of the client
address, and the one-hour submission cache contains only a random reference.
Application logs retain only the reference, accepted flag and transport message
ID. The existing Localmail metadata log contains the fixed subject/reference,
not the visitor's message or subject. Mailbox/server log retention still needs
its separate responsible-owner review; this implementation does not invent a
deletion period for those independent systems.

Use the existing exact-SHA deploy script with `--legal-preview`. The session
driver is now explicitly `file` in `config/session.php`; the legacy unused
SESSION_DRIVER value in an existing environment file does not override it.
The deployment already prepares its own session/cache directories. Verify
ordinary GET, invalid input, CSRF refusal and exactly one clearly marked real
test submission to the authorized recipients; keep all other tests synthetic.
The feature's regression suite must never send actual email.

Rollback uses a locally prepared, guarded pushed-revert through the existing
deploy entry point, preserving runtime media and all unrelated work.
