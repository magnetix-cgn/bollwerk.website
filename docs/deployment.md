# Preview deployment plan

Status: locally implemented and under verification; no public deployment.
Requested hostname: https://bollwerk.eventhacker.de/

There is no established Bollwerk website deployment mechanism or application
directory on the inspected application host. The canonical Rules require
approval for establishing a new mechanism before changing the target server.
The host and DNS destination must be explicitly resolved first. Local hostname
resolution currently points at the Bollwerk LAN host; this is not proof of the
authoritative public DNS record or a working application.

## Proposed isolated preview

Use the existing application host, a dedicated `/var/www/bollwerk-website`
checkout and a dedicated Apache virtual host. Serve only its `public/`
directory. Preserve every other virtual host and the existing official site.
Before enabling public access, resolve legal requirements or use the existing
approved authenticated preview gateway. `noindex` is not access protection.

The preview uses reviewed JSON content, file cache and array sessions. It does
not require a database, mail service, queues, migrations or credentials from
another application. Add a dedicated database only when an approved feature
actually needs one. Never copy the Eventhacker `.env` or database.

## Release sequence after host/mechanism approval

1. Inspect authoritative A/AAAA records and their ownership. Export the existing
   RRsets before any approved change. Change only this exact hostname, if needed.
2. Confirm PHP 8.3+, Composer, Apache rewrite/SSL, Certbot, service identity and
   the intended preview access policy. Do not install prerequisites implicitly.
3. Use a clean task checkout. Run `composer validate --no-check-publish`,
   `composer install --no-dev --prefer-dist --no-interaction`,
   `php tests/verify.php`, `php artisan view:cache` and `git diff --check`.
4. Commit through the Git skill. Run the existing configuration policy and
   checksum-pinned secret scan for every outgoing commit, then guarded-push
   the reviewed branch. Review and merge before deployment.
5. Bootstrap the dedicated server checkout from the pushed, verified Git
   repository using the approved installer. Store a new independent runtime
   APP_KEY only in its untracked `.env`, with APP_DEBUG=false. Create only its
   own cache, sessions, views and log directories with the selected service
   identity. Do not run database commands.
6. Deploy only the exact approved SHA under a per-site lock. Refuse dirty,
   divergent or concurrently updated checkouts. Record previous and target
   SHAs and every deployment result. Install locked dependencies and cache
   configuration, routes and views. Fail closed on any error.
7. Use the existing hosting_hetzner Let's Encrypt workflow for the dedicated
   hostname and exact `public/` root after authoritative DNS and access policy
   are verified. Preserve unrelated vhosts and certificate configuration.
8. Verify HTTPS with normal certificate validation, `/up`, expected title and
   body, all pages, local assets, robots headers and mobile/browser flows.
   Verify that unrelated sites remain operational. Only then report live status.

## Rollback

Record the previous release before an update. Prepare and push a reviewed
revert through the same credential guard, then deploy it with the same lock
and exact-SHA checks. Restore only this site's captured host configuration
if its initial activation fails. Preserve runtime keys, original media and
all unrelated server files. No forced reset or direct production source edit.
