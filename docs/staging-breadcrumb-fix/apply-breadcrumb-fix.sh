#!/usr/bin/env bash
# Campaign breadcrumb fix for STAGING ONLY (staging.animalwrites.in). Run from the repo root.
#   Dry run (default): checks the server still matches this kit and prints the plan. Changes nothing.
#   Apply:             APPLY=1 bash docs/staging-breadcrumb-fix/apply-breadcrumb-fix.sh
#   Rollback:          ROLLBACK=<backup-dir-name> bash docs/staging-breadcrumb-fix/apply-breadcrumb-fix.sh
# Changes: functions.php (one require line added) and the new file inc/breadcrumb-fix.php. Nothing else.
set -euo pipefail

HOST="${AW_SSH_HOST:-u544169507@46.28.45.135}"
PORT="${AW_SSH_PORT:-65002}"
KEY="${AW_SSH_KEY:-$HOME/.ssh/hostinger_aw}"
SITE='domains/staging.animalwrites.in/public_html'
TH='wp-content/themes/kits-by-wugweb'
STAMP="$(date +%Y%m%d-%H%M%S)"
BACKUP="aw-backups/breadcrumb-fix-${STAMP}"
KIT_DIR="$(cd "$(dirname "$0")" && pwd)/after"
SSH=(ssh -i "$KEY" -p "$PORT" -o ConnectTimeout=20 "$HOST")
EXP_FUNCTIONS='9668b618254703556683a585ac84af636c5e678c52e0b3c6f36252fb1e9c0414'

if [ -n "${ROLLBACK:-}" ]; then
  echo "Rolling back from ~/aw-backups/${ROLLBACK} ..."
  "${SSH[@]}" bash -s <<REMOTE
set -e
cd ~/$SITE
test "\$(wp option get home)" = "https://staging.animalwrites.in" || { echo "NOT STAGING, stop"; exit 1; }
B=~/aw-backups/${ROLLBACK}
test -f "\$B/functions.php" || { echo "no backup \$B"; exit 1; }
cp -p "\$B/functions.php" $TH/functions.php
mkdir -p ~/aw-backups/breadcrumb-fix-new-files-${ROLLBACK}
[ -f $TH/inc/breadcrumb-fix.php ] && mv $TH/inc/breadcrumb-fix.php ~/aw-backups/breadcrumb-fix-new-files-${ROLLBACK}/
wp cache flush >/dev/null 2>&1 || true
echo "rollback done"
REMOTE
  exit 0
fi

# 1. Preflight (read-only).
"${SSH[@]}" bash -s <<REMOTE
set -e
cd ~/$SITE
test "\$(wp option get home)" = "https://staging.animalwrites.in" || { echo "NOT STAGING, stop"; exit 1; }
got=\$(sha256sum $TH/functions.php | cut -d' ' -f1); [ "\$got" = "$EXP_FUNCTIONS" ] || { echo "CHANGED since kit: functions.php"; exit 1; }
echo "ok functions.php"
if [ -e $TH/inc/breadcrumb-fix.php ]; then echo "inc/breadcrumb-fix.php already exists, stop"; exit 1; fi
REMOTE

if [ "${APPLY:-0}" != "1" ]; then
  echo
  echo "DRY RUN. Preflight passed. Nothing changed on the site."
  echo "  functions.php       + one require: inc/breadcrumb-fix.php (after the error-page-block line)"
  echo "  inc/breadcrumb-fix.php (new): Campaign Hub crumb links to /campaigns/; Home crumb shows the word Home"
  echo "To apply: APPLY=1 bash docs/staging-breadcrumb-fix/apply-breadcrumb-fix.sh"
  exit 0
fi

# 2. Backup on the server.
"${SSH[@]}" bash -s <<REMOTE
set -e
cd ~/$SITE
mkdir -p ~/$BACKUP
cp -p $TH/functions.php ~/$BACKUP/functions.php
echo "backed up to ~/$BACKUP"
REMOTE

# 3. Lint the kit locally, then upload and apply.
for f in "$KIT_DIR/functions.php" "$KIT_DIR/inc/breadcrumb-fix.php"; do php -l "$f" >/dev/null || { echo "php -l failed: $f"; exit 1; }; done
TMP="$(mktemp -d)"
tar -C "$KIT_DIR/.." -czf "$TMP/kit.tgz" after
scp -i "$KEY" -P "$PORT" "$TMP/kit.tgz" "$HOST:aw-breadcrumb-fix-kit-${STAMP}.tgz"
rm -rf "$TMP"
"${SSH[@]}" bash -s <<REMOTE
set -e
cd ~/$SITE
mkdir -p ~/aw-breadcrumb-fix-${STAMP} && tar -xzf ~/aw-breadcrumb-fix-kit-${STAMP}.tgz -C ~/aw-breadcrumb-fix-${STAMP}
K=~/aw-breadcrumb-fix-${STAMP}/after
cp "\$K/inc/breadcrumb-fix.php" $TH/inc/breadcrumb-fix.php
cp "\$K/functions.php" $TH/functions.php
wp cache flush >/dev/null 2>&1 || true
echo "applied"
REMOTE
echo "Backup on the server: ~/$BACKUP. Next: bash docs/staging-breadcrumb-fix/checks-breadcrumb.sh"
