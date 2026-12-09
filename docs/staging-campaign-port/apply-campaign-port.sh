#!/usr/bin/env bash
# Campaign port (PR #200) for STAGING ONLY. Run from the repo root.
#   Dry run (default): reads staging, compares files, php -l, changes nothing on the site.
#   Apply:             APPLY=1 bash docs/staging-campaign-port/apply-campaign-port.sh
#   Rollback:          ROLLBACK=<backup-dir-name> bash docs/staging-campaign-port/apply-campaign-port.sh
#   Render check only: CHECK=1 bash docs/staging-campaign-port/apply-campaign-port.sh
# Env (optional): AW_COOKIE = a staging login cookie string, for the render check. Without it a login-gated
# staging shows the login page, and the render check reports UNVERIFIED rather than PASS.
#
# Path mapping: repo themes/kits-by-wugweb/<rel>  ->  staging wp-content/themes/kits-by-wugweb/<rel>
# (the repo keeps the theme in a subfolder; staging's theme folder is flat). Only the 55 files in files.txt are
# installed; nothing else in the theme is touched. Backups go to ~/aw-backups/campaign-port-<stamp>/.
set -euo pipefail

HOST="${AW_SSH_HOST:-u544169507@46.28.45.135}"
PORT="${AW_SSH_PORT:-65002}"
KEY="${AW_SSH_KEY:-$HOME/.ssh/hostinger_aw}"
SITE='domains/staging.animalwrites.in/public_html'
TH='wp-content/themes/kits-by-wugweb'
HOME_URL='https://staging.animalwrites.in'
# Pinned: the PR head this kit was built from. Rebuild the kit if the PR head changes.
KIT_COMMIT='ddc5069a6275f411f635593a35ed3c3b3b00d9fa'
STAMP="$(date +%Y%m%d-%H%M%S)"
BACKUP="aw-backups/campaign-port-${STAMP}"
KIT="$(cd "$(dirname "$0")" && pwd)"
REPO="$(cd "$KIT/../.." && pwd)"
FILES="$KIT/files.txt"
TAR="${TMPDIR:-/tmp}/campaign-port-${KIT_COMMIT:0:10}.tar"
SSH=(ssh -i "$KEY" -p "$PORT" -o ConnectTimeout=20 "$HOST")

git -C "$REPO" cat-file -e "$KIT_COMMIT^{commit}" || { echo "KIT_COMMIT $KIT_COMMIT not in this clone; git fetch origin first"; exit 1; }

# 0. Build the payload from the pinned commit: only the listed files, theme-relative after extraction.
sed 's#^#themes/kits-by-wugweb/#' "$FILES" | xargs git -C "$REPO" archive --format=tar "$KIT_COMMIT" -- > "$TAR"
KIT_HASH="$(shasum -a 256 "$TAR" | cut -d' ' -f1)"
echo "kit commit: $KIT_COMMIT"
echo "kit hash (payload tar sha256): $KIT_HASH"
echo "files: $(wc -l < "$FILES" | tr -d ' ')"

# 0b. Local php -l on every PHP file in the payload, before anything goes to staging.
LOCAL_X="$(mktemp -d)"
tar -x --strip-components=2 -C "$LOCAL_X" -f "$TAR"
bad=0
while IFS= read -r f; do
  case "$f" in *.php) php -l "$LOCAL_X/$f" >/dev/null || { echo "LOCAL PHP LINT FAIL: $f"; bad=1; } ;; esac
done < "$FILES"
[ "$bad" = 0 ] || { echo "stop: local lint failed"; exit 1; }
echo "local php -l: all PHP files pass"

MODE=dry
[ "${APPLY:-}" = 1 ] && MODE=apply
[ -n "${ROLLBACK:-}" ] && MODE=rollback
[ "${CHECK:-}" = 1 ] && MODE=check

if [ "$MODE" = rollback ]; then
  echo "Rolling back from ~/aw-backups/${ROLLBACK} ..."
  "${SSH[@]}" "SITE_DIR='$SITE' TH='$TH' BK='aw-backups/${ROLLBACK}' bash -s" <<'REMOTE'
set -e
cd ~/"$SITE_DIR"
test "$(wp option get home)" = "https://staging.animalwrites.in" || { echo "NOT STAGING, stop"; exit 1; }
test -f ~/"$BK/manifest.txt" || { echo "backup incomplete: $BK"; exit 1; }
while IFS=$'\t' read -r kind rel; do
  if [ "$kind" = CHANGED ]; then cp -p ~/"$BK/files/$rel" "$TH/$rel"
  elif [ "$kind" = NEW ]; then rm -f "$TH/$rel"; fi
done < ~/"$BK/manifest.txt"
wp cache flush >/dev/null 2>&1 || true
echo "rollback done"
REMOTE
  exit 0
fi

# 1. Upload the payload over stdin (never in the command string), then run the check with short variables only.
STAGE_ID="$STAMP"
WORK="$(mktemp -d)"
cp "$TAR" "$WORK/payload.tar"
cp "$FILES" "$WORK/files.txt"
tar -cf - -C "$WORK" payload.tar files.txt | "${SSH[@]}" "mkdir -p ~/aw-stage/$STAGE_ID && tar -x -C ~/aw-stage/$STAGE_ID"
"${SSH[@]}" "SITE_DIR='$SITE' TH='$TH' BK='$BACKUP' MODE='$MODE' STAGE_ID='$STAGE_ID' bash -s" <<'REMOTE'
set -euo pipefail
cd ~/"$SITE_DIR"
test "$(wp option get home)" = "https://staging.animalwrites.in" || { echo "NOT STAGING, stop"; exit 1; }
test -d "$TH" || { echo "theme folder missing: $TH"; exit 1; }
SCRATCH=~/aw-stage/$STAGE_ID
mkdir -p "$SCRATCH/new"
tar -x --strip-components=2 -C "$SCRATCH/new" -f "$SCRATCH/payload.tar"
bad=0
while IFS= read -r f; do
  rel="$f"
  case "$rel" in *.php) php -l "$SCRATCH/new/$rel" >/dev/null || { echo "REMOTE PHP LINT FAIL: $rel"; bad=1; } ;; esac
  if [ ! -e "$TH/$rel" ]; then echo "NEW     $rel"
  elif cmp -s "$TH/$rel" "$SCRATCH/new/$rel"; then echo "SAME    $rel"
  else echo "CHANGED $rel"; fi
done < "$SCRATCH/files.txt"
[ "$bad" = 0 ] || { echo "stop: staging lint failed"; exit 1; }
echo "remote php -l: all PHP files pass"
if [ "$MODE" != apply ]; then echo "DRY RUN: nothing changed. Scratch copy: $SCRATCH"; exit 0; fi

# 2. Apply: back up CHANGED files and write a manifest, then install.
mkdir -p ~/"$BK/files"
: > ~/"$BK/manifest.txt"
while IFS= read -r f; do
  rel="$f"
  if [ -e "$TH/$rel" ] && ! cmp -s "$TH/$rel" "$SCRATCH/new/$rel"; then
    mkdir -p ~/"$BK/files/$(dirname "$rel")"; cp -p "$TH/$rel" ~/"$BK/files/$rel"
    printf 'CHANGED\t%s\n' "$rel" >> ~/"$BK/manifest.txt"
  elif [ ! -e "$TH/$rel" ]; then
    printf 'NEW\t%s\n' "$rel" >> ~/"$BK/manifest.txt"
  fi
  mkdir -p "$TH/$(dirname "$rel")"; cp -p "$SCRATCH/new/$rel" "$TH/$rel"
done < "$SCRATCH/files.txt"
wp cache flush >/dev/null 2>&1 || true
echo "applied. backup: ~/$BK  manifest: $(wc -l < ~/"$BK/manifest.txt") entries"
REMOTE

if [ "$MODE" = apply ]; then
  echo "APPLIED. Backup name: campaign-port-${STAMP}. Rollback: ROLLBACK=campaign-port-${STAMP}"
fi

# 3. Render check (read-only, runs in every mode except rollback).
CHECK_PATHS=(
  "/|home (aw-home)"
  "/campaigns/|campaigns list (aw-campaign)"
  "/news/|card list (aw-cards)"
  "/library/|hub list (aw-hubs)"
  "/no-such-page-kit-check/|404"
)
CAMPAIGN_URL="$("${SSH[@]}" "cd ~/$SITE && wp eval 'echo get_permalink( get_posts( array( \"post_type\" => \"aw_campaign\", \"post_status\" => \"publish\", \"numberposts\" => 1 ) )[0] ?? 0 );' 2>/dev/null" || true)"
if [ -n "$CAMPAIGN_URL" ] && [ "$CAMPAIGN_URL" != 0 ]; then
  CHECK_PATHS+=("${CAMPAIGN_URL#"$HOME_URL"}|campaign single (aw-campaign)")
else
  echo "campaign single: no published aw_campaign post found; check skipped"
fi

echo "--- render check (fatal = page contains a PHP fatal/critical error marker) ---"
for entry in "${CHECK_PATHS[@]}"; do
  path="${entry%%|*}"; label="${entry#*|}"
  out="$("${SSH[@]}" "curl -s -o /tmp/aw-render.html -w '%{http_code}' ${AW_COOKIE:+-H 'Cookie: $AW_COOKIE'} '$HOME_URL$path'; \
    fatal=\$(grep -ciE 'There has been a critical error|Fatal error|Parse error|Uncaught ' /tmp/aw-render.html || true); \
    login=\$(grep -ci 'wp-login' /tmp/aw-render.html || true); echo \"fatal=\$fatal login=\$login\"" 2>&1 || true)"
  code="$(echo "$out" | head -1)"
  flags="$(echo "$out" | tail -1)"
  if [[ "$flags" == *"login=0"* ]] || [ -n "${AW_COOKIE:-}" ]; then
    if [[ "$flags" == *"fatal=0"* ]]; then verdict=PASS; else verdict=FAIL; fi
  else
    verdict=UNVERIFIED-login-gate
  fi
  echo "$verdict  $path  [$label]  http=$code  $flags"
done
echo "--- end render check ---"
