# Preview deployment plan

Status: isolated preview deployed and HTTPS/browser-verified on 4 December 2026.
Requested hostname: https://bollwerk.eventhacker.de/

The operator-approved `scripts/deploy-app.sh` is now the application release
mechanism for the dedicated preview directory. The canonical Rules required
approval for establishing this mechanism before changing the target server.
The operator explicitly approved the isolated AI-server installation, dedicated
Apache host, HTTPS and the exact hostname's DNS correction on 4 December 2026.
The host and DNS destination were resolved through the designated inventory.
The exact hostname's A record was corrected through the hosting skill after
capturing its previous state. Existing DNS caches can retain the former record
for its previous TTL. The public hostname was independently opened in Chrome
Magic with normal DNS resolution and valid HTTPS. The local resolver's earlier
stale response was not bypassed by changing system DNS or hosts files.

## Verified initial activation

The application health endpoint, pages, search and assets passed 14 HTTPS
checks, with tested response bodies and assets matching local bytes. A public
browser check confirmed the expected title, secure context, loaded images and
no horizontal overflow. The certificate is valid for this exact hostname;
renewal uses the existing Certbot timer and the hosting skill's dedicated
Apache reload hook. Existing unrelated virtual hosts were preserved.

## Proposed isolated preview

Use the approved existing application host, a dedicated `/var/www/bollwerk-website`
checkout and a dedicated Apache virtual host. Serve only its `public/`
directory. Preserve every other virtual host and the existing official site.
Before enabling public access, resolve legal requirements or use the existing
approved authenticated preview gateway. `noindex` is not access protection.

The preview uses reviewed JSON content, file cache and array sessions. It does
not require a database, mail service, queues, migrations or credentials from
another application. Add a dedicated database only when an approved feature
actually needs one. Never copy the Eventhacker `.env` or database.

## Release sequence after host/mechanism approval

The application bootstrap/update entry point is `scripts/deploy-app.sh`.
Run it from the clean pushed main checkout with the full approved SHA:

```sh
XVX_ROOT=/home/magnetix/projects/xvx \
XVX_GITLEAKS_BIN=/tmp/xvx408_gitleaks/gitleaks \
bash scripts/deploy-app.sh EXACT_RELEASE_SHA
```

It uses the existing root SSH route and rechecks the exact release with the
unchanged published credential guard before any remote operation. A new
dedicated directory is marked as managed; an existing unmanaged directory is
refused. Dependencies are locked and Composer plugins/scripts are disabled.
The dedicated runtime key is independent, file-based content needs no database,
and the service identity runs application checks and cache compilation. TLS and
DNS use the separate established hosting skill; the app script does not reload
Apache, modify DNS or touch another application.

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
   Clear the old route cache before verification so new routes are tested.
   Require the explicit verification-success result as well as a successful
   process exit: the framework exception handler can render a failed standalone
   check while returning exit status zero.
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

## Content-addressed club video

The selected video is runtime media and is excluded from Git. Its public hash,
byte count and same-origin path are pinned in `config/club_video.php`. For the
first release of that media, set `BOLLWERK_VIDEO_FILE` to the verified local web
MP4 when invoking the existing exact-release script. The unchanged credential
guard runs before staging. The existing managed checkout receives a private
conditional/ignore-existing stage file; mismatches are preserved and rejected.
Under the deployment lock, the remote release validates its committed manifest
and existing/staged bytes before touching the application checkout. The exact
file becomes public atomically before the new player view is activated. Later
releases can omit the variable while the correct public file remains present.
Do not commit MP4s, copy originals into the public tree or overwrite mismatches.
For local browser tests, copy the verified derivative to its configured public
path after checking its SHA-256. No additional PHP dependency is required.


## Reviewed legal draft preview

For the operator-reviewed v1.2 legal preview, use the same exact-release workflow:

```sh
XVX_ROOT=/home/magnetix/projects/xvx \
XVX_GITLEAKS_BIN=/tmp/xvx408_gitleaks/gitleaks \
bash scripts/deploy-app.sh EXACT_RELEASE_SHA --legal-preview
```

This explicit mode validates the recorded operator approval, reviewed document
hashes, exact preview hostname and nonindexable configuration. It does not mark
business facts verified or provide final legal sign-off. Without the flag, the
strict final legal gate remains required. The server lock, clean worktree,
fast-forward history, exact remote SHA, pinned secret/configuration guard,
application checks and cache verification remain unchanged. Preserve all runtime
media and unrelated applications. Verify the three complete legal pages over
normal HTTPS and in the browser after release; do not claim official-domain
publication or final legal acceptance from this preview authorization.
