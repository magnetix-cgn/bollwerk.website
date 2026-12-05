#!/usr/bin/env bash
set -euo pipefail

# Execute the remote section as root through the existing authorized SSH route.
[[ ( $# == 1 || ( $# == 2 && "${2:-}" == --legal-preview ) ) && "${1:-}" =~ ^[a-f0-9]{40}$ ]] || { echo 'Usage: deploy-app.sh EXACT_RELEASE_SHA [--legal-preview]' >&2; exit 64; }
release=$1
repo_root=$(git -C "$(dirname "${BASH_SOURCE[0]}")" rev-parse --show-toplevel)
cd "$repo_root"
[[ -z "$(git status --porcelain)" ]] || { echo 'Use a clean release checkout.' >&2; exit 1; }
[[ "$(git rev-parse HEAD)" == "$release" ]] || { echo 'Checkout must match the release.' >&2; exit 1; }
if [[ "${2:-}" == --legal-preview ]]; then
    php scripts/check-legal-release.php --preview bollwerk.eventhacker.de
else
    php scripts/check-legal-release.php
fi
[[ "$(git remote get-url origin)" == https://github.com/magnetix-cgn/bollwerk.website.git ]] || exit 1
[[ "$(git ls-remote origin refs/heads/main | cut -f1)" == "$release" ]] || { echo 'Release must be the pushed main tip.' >&2; exit 1; }

# Reconstruct the unchanged published guard and inspect the exact release tree
# and commit patch. The scanner validates its own pinned binary checksum.
xvx_root=${XVX_ROOT:?Set XVX_ROOT to the existing XvX checkout}
"$xvx_root/xvx-venv/bin/python" - "$xvx_root" "$repo_root" "$release" <<'PY'
import importlib.util
from pathlib import Path
import subprocess
import sys
import tempfile

root, repo, release = Path(sys.argv[1]), Path(sys.argv[2]), sys.argv[3]
revision = 'ff4e631a832bf9415572e6ff83ae9324f6d7d12c'
with tempfile.TemporaryDirectory(prefix='bollwerk-release-guard-') as folder:
    guard_root = Path(folder)
    for relative in ['skills-available/git/push_guard.py', 'deploy/credential-guard/check_config.py']:
        path = guard_root / relative
        path.parent.mkdir(parents=True, exist_ok=True)
        path.write_bytes(subprocess.check_output(['git', '--no-replace-objects', '-C', str(root), 'show', revision + ':' + relative]))
    spec = importlib.util.spec_from_file_location('release_guard', guard_root / 'skills-available/git/push_guard.py')
    guard = importlib.util.module_from_spec(spec)
    spec.loader.exec_module(guard)
    guard._check_configurations(repo, [release])
    guard._scan(repo, release + '^!', guard._scanner())
print('Exact release configuration and pinned secret scans passed.')
PY

read -r video_sha video_bytes < <(php -r '$v=require "config/club_video.php"; if (!preg_match("~^[a-f0-9]{64}$~",$v["sha256"]??"") || ($v["src"]??"")!=="/assets/videos/".$v["sha256"].".mp4" || !is_int($v["bytes"]??null) || $v["bytes"]<1) {exit(1);} echo $v["sha256"]," ",$v["bytes"],PHP_EOL;')
[[ "$video_sha" =~ ^[a-f0-9]{64}$ && "$video_bytes" =~ ^[0-9]+$ ]] || { echo 'Invalid video manifest.' >&2; exit 1; }
if [[ -n "${BOLLWERK_VIDEO_FILE:-}" ]]; then
    [[ -f "$BOLLWERK_VIDEO_FILE" && ! -L "$BOLLWERK_VIDEO_FILE" && "$(sha256sum "$BOLLWERK_VIDEO_FILE" | cut -d ' ' -f1)" == "$video_sha" && "$(stat -c%s "$BOLLWERK_VIDEO_FILE")" == "$video_bytes" ]] || { echo 'Video does not match the reviewed manifest.' >&2; exit 1; }
    ssh -o BatchMode=yes -o ConnectTimeout=15 root@ai 'test -d /var/www/bollwerk-website/.git && test ! -L /var/www/bollwerk-website && test "$(cat /var/www/bollwerk-website/.git/bollwerk-managed)" = https://github.com/magnetix-cgn/bollwerk.website.git'
    rsync -rt --ignore-existing --chmod=F600 "$BOLLWERK_VIDEO_FILE" "root@ai:/var/www/bollwerk-website/.git/video-$video_sha.mp4"
fi

ssh -o BatchMode=yes -o ConnectTimeout=15 root@ai bash -s -- "$release" "$video_sha" "$video_bytes" <<'REMOTE'
set -euo pipefail
[[ $EUID == 0 ]] || { echo 'Execute as root.' >&2; exit 1; }
release=$1
video_sha=$2
video_bytes=$3
[[ "$video_sha" =~ ^[a-f0-9]{64}$ && "$video_bytes" =~ ^[0-9]+$ ]] || exit 64
[[ "$release" =~ ^[a-f0-9]{40}$ ]] || exit 64
app=/var/www/bollwerk-website
origin=https://github.com/magnetix-cgn/bollwerk.website.git
exec 9>/var/lock/bollwerk-website-deploy.lock
flock -n 9 || { echo 'Another Bollwerk release is active.' >&2; exit 1; }
[[ ! -L "$app" ]] || { echo 'Refusing a symbolic-link application directory.' >&2; exit 1; }
if [[ ! -e "$app" ]]; then
    git clone --no-checkout "$origin" "$app"
    printf '%s\n' "$origin" > "$app/.git/bollwerk-managed"
    git -C "$app" checkout main
fi
[[ -d "$app/.git" && "$(cat "$app/.git/bollwerk-managed")" == "$origin" ]] || { echo 'Unmanaged application directory; preserve it.' >&2; exit 1; }
cd "$app"
[[ "$(git remote get-url origin)" == "$origin" && -z "$(git status --porcelain)" ]] || { echo 'Remote mismatch or dirty server worktree.' >&2; exit 1; }
previous=$(git rev-parse HEAD)
git fetch origin main
[[ "$(git rev-parse origin/main)" == "$release" ]] || { echo 'Remote release changed.' >&2; exit 1; }
git merge-base --is-ancestor HEAD "$release" || { echo 'Divergent server history.' >&2; exit 1; }
# Verify required runtime media before changing the application checkout.
git show "$release":config/club_video.php | php -r '$v=eval("?>".stream_get_contents(STDIN)); if (($v["sha256"]??null)!==$argv[1] || ($v["bytes"]??null)!==(int)$argv[2] || ($v["src"]??null)!=="/assets/videos/".$argv[1].".mp4") {exit(1);}' "$video_sha" "$video_bytes"
[[ ! -L public/assets && ! -L public/assets/videos ]] || { echo 'Refusing symbolic-link media directories.' >&2; exit 1; }
video_target="public/assets/videos/$video_sha.mp4"
video_staged=".git/video-$video_sha.mp4"
if [[ -e "$video_target" || -L "$video_target" ]]; then
    [[ -f "$video_target" && ! -L "$video_target" && "$(sha256sum "$video_target" | cut -d ' ' -f1)" == "$video_sha" && "$(stat -c%s "$video_target")" == "$video_bytes" ]] || { echo 'Existing video differs; preserve it.' >&2; exit 1; }
else
    [[ -f "$video_staged" && ! -L "$video_staged" && "$(sha256sum "$video_staged" | cut -d ' ' -f1)" == "$video_sha" && "$(stat -c%s "$video_staged")" == "$video_bytes" ]] || { echo 'Stage the exact verified video before deployment.' >&2; exit 1; }
fi
printf '%s previous=%s target=%s status=started\n' "$(date -u +%FT%TZ)" "$previous" "$release" >> .git/deploy.log
trap 'printf "%s target=%s status=failed\n" "$(date -u +%FT%TZ)" "$release" >> .git/deploy.log' ERR
if [[ ! -e "$video_target" ]]; then
    install -d -m 0755 public/assets/videos
    video_pending=$(mktemp .git/video-ready.XXXXXXXX)
    install -m 0644 "$video_staged" "$video_pending"
    mv -n "$video_pending" "$video_target"
    [[ ! -e "$video_pending" ]] || rm "$video_pending"
    [[ "$(sha256sum "$video_target" | cut -d ' ' -f1)" == "$video_sha" ]] || { echo 'Published video checksum mismatch.' >&2; exit 1; }
fi
printf '%s target=%s video_sha256=%s status=media-ready\n' "$(date -u +%FT%TZ)" "$release" "$video_sha" >> .git/deploy.log
git merge --ff-only "$release"
COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --prefer-dist --no-plugins --no-scripts --no-interaction --no-progress
install -d -o root -g www-data -m 2770 storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R root:www-data storage bootstrap/cache
find storage bootstrap/cache -type d -exec chmod 2770 {} +
find storage bootstrap/cache -type f ! -name .gitignore -exec chmod 0660 {} +
if [[ ! -f .env ]]; then
    umask 027
    printf '%s\n' 'APP_NAME="Bollwerk Köln"' 'APP_ENV=production' 'APP_KEY=' 'APP_DEBUG=false' 'APP_URL=https://bollwerk.eventhacker.de' 'APP_LOCALE=de' 'SESSION_DRIVER=array' 'CACHE_STORE=file' 'LOG_CHANNEL=single' > .env
    php artisan key:generate --force --no-interaction
fi
chown root:www-data .env
chmod 0440 .env
chmod 0700 .git
runuser -u www-data -- php artisan config:clear
runuser -u www-data -- php artisan route:clear
verification=$(runuser -u www-data -- php tests/verify.php)
printf '%s\n' "$verification"
verification_pattern='^[0-9]+ verification checks passed\.$'
[[ "$verification" =~ $verification_pattern ]] || { echo 'Application verification did not report success.' >&2; exit 1; }
runuser -u www-data -- php artisan config:cache
runuser -u www-data -- php artisan route:cache
runuser -u www-data -- php artisan view:cache
[[ -z "$(git status --porcelain)" ]] || { echo 'Server worktree changed during release.' >&2; exit 1; }
printf '%s previous=%s target=%s status=app-ready\n' "$(date -u +%FT%TZ)" "$previous" "$release" >> .git/deploy.log
trap - ERR
echo "Bollwerk application ready at release $release; DNS, Apache and HTTPS are verified separately."
REMOTE
