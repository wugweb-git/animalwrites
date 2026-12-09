#!/usr/bin/env bash
# Campaign port (PR #200) for STAGING ONLY. Run from the repo root.
#   Dry run (default): reads staging, plans every file (NEW / PATCH / SAME / FAIL), runs the render check before. Writes nothing.
#   Apply:             APPLY=1 bash docs/staging-campaign-port/apply-campaign-port.sh
#   Rollback:          ROLLBACK=campaign-port-<stamp> bash docs/staging-campaign-port/apply-campaign-port.sh
#
# Path map: repo themes/kits-by-wugweb/assets/site/<rel> -> <rel> (staging's theme is flat).
#           repo themes/kits-by-wugweb/<other>            -> <other>.
# Files that exist on staging are PATCHED: only the PR's own hunks (origin/wordpress-dev -> PR head) are applied with
# zero fuzz; a single anchor mismatch fails the whole plan and nothing is written. Files that are absent on staging
# are installed whole. Nothing else in the theme is touched.
# Render check: wp-cli in-process (login gate does not apply), before and after, with byte deltas.
set -euo pipefail

HOST="${AW_SSH_HOST:-u544169507@46.28.45.135}"
PORT="${AW_SSH_PORT:-65002}"
KEY="${AW_SSH_KEY:-$HOME/.ssh/hostinger_aw}"
SITE='domains/staging.animalwrites.in/public_html'
TH='wp-content/themes/kits-by-wugweb'
# The PR head this kit was built from, and the live base it is diffed against.
KIT_COMMIT='ddc5069a6275f411f635593a35ed3c3b3b00d9fa'
LIVE_REF='origin/wordpress-dev'
STAMP="$(date +%Y%m%d-%H%M%S)"
KIT="$(cd "$(dirname "$0")" && pwd)"
REPO="$(cd "$KIT/../.." && pwd)"
LIST="$KIT/files.txt"                       # repo paths, one per line
SSH=(ssh -i "$KEY" -p "$PORT" -o ConnectTimeout=20 "$HOST")
# Rehearsal (no network): AW_LOCAL_REHEARSAL=<dir relative to HOME> runs the same steps against a local fake staging tree.
if [ -n "${AW_LOCAL_REHEARSAL:-}" ]; then SSH=(bash -c); SITE="$AW_LOCAL_REHEARSAL"; fi

git -C "$REPO" cat-file -e "$KIT_COMMIT^{commit}" || { echo "KIT_COMMIT not in this clone; git fetch origin first"; exit 1; }
git -C "$REPO" cat-file -e "$LIVE_REF^{commit}" || { echo "$LIVE_REF not in this clone; git fetch origin first"; exit 1; }

MODE=dry
[ "${APPLY:-}" = 1 ] && MODE=apply
[ -n "${ROLLBACK:-}" ] && MODE=rollback

if [ "$MODE" = rollback ]; then
  echo "Rolling back from ~/aw-backups/${ROLLBACK} ..."
  "${SSH[@]}" "SITE_DIR='$SITE' TH='$TH' MODE=rollback BK='aw-backups/${ROLLBACK}' bash -s" < "$KIT/remote.sh"
  exit 0
fi

# 0. Build the package from the pinned commit.
WORK="$(mktemp -d)"
PKG="$WORK/pkg"
mkdir -p "$PKG/files" "$PKG/patches"
: > "$PKG/plan.txt"
map() { local r="${1#themes/kits-by-wugweb/}"; r="${r#assets/site/}"; printf '%s' "$r"; }
seen=" "; n=0
while IFS= read -r repo; do
  [ -z "$repo" ] && continue
  target="$(map "$repo")"
  case "$seen" in *" $target "*) echo "TARGET COLLISION after mapping: $target"; exit 1 ;; esac
  seen="$seen$target "
  mkdir -p "$PKG/files/$(dirname "$target")"
  git -C "$REPO" show "$KIT_COMMIT:$repo" > "$PKG/files/$target"
  if git -C "$REPO" cat-file -e "$LIVE_REF:$repo" 2>/dev/null; then
    n=$((n + 1)); pn="$(printf '%03d.diff' "$n")"
    git -C "$REPO" diff --no-color -U3 "$LIVE_REF" "$KIT_COMMIT" -- "$repo" \
      | sed -e "s#a/$repo#a/$target#" -e "s#b/$repo#b/$target#" > "$PKG/patches/$pn"
    printf '%s\tLIVE\t%s\n' "$target" "$pn" >> "$PKG/plan.txt"
  else
    printf '%s\tNEW\t-\n' "$target" >> "$PKG/plan.txt"
  fi
done < "$LIST"

bad=0
while IFS=$'\t' read -r target _ _; do
  case "$target" in *.php) php -l "$PKG/files/$target" >/dev/null || { echo "LOCAL PHP LINT FAIL: $target"; bad=1; } ;; esac
done < "$PKG/plan.txt"
[ "$bad" = 0 ] || { echo "stop: local lint failed"; exit 1; }

tar -cf "$WORK/payload.tar" -C "$PKG" .
echo "kit commit:  $KIT_COMMIT"
echo "kit hash:    $(shasum -a 256 "$WORK/payload.tar" | cut -d' ' -f1)"
echo "files:       $(wc -l < "$PKG/plan.txt" | tr -d ' ')  (live-base patches: $n, new in PR: $(grep -c $'\tNEW\t' "$PKG/plan.txt" || true))"
echo "local php -l: all PHP files pass"
echo "--- path map (repo -> staging theme) ---"
awk -F'\t' '{printf "  %-60s  %s\n", $1, $2}' "$PKG/plan.txt"

# 1. Upload the package over stdin (never in the command string), then render BEFORE.
ID="$STAMP"
"${SSH[@]}" "mkdir -p ~/aw-stage/$ID/pkg && tar -x -C ~/aw-stage/$ID/pkg" < "$WORK/payload.tar"
echo "--- render BEFORE ---"
"${SSH[@]}" "SITE_DIR='$SITE' bash -s" < "$KIT/render.sh" | tee "$WORK/before.txt"

# 2. Plan (and apply, if APPLY=1). The remote script refuses to write if any file fails its plan.
echo "--- plan$( [ "$MODE" = apply ] && echo ' and apply') ---"
"${SSH[@]}" "SITE_DIR='$SITE' TH='$TH' MODE='$MODE' STAGE_ID='$ID' BK='aw-backups/campaign-port-$ID' bash -s" < "$KIT/remote.sh"

if [ "$MODE" = apply ]; then
  echo "--- render AFTER ---"
  "${SSH[@]}" "SITE_DIR='$SITE' bash -s" < "$KIT/render.sh" | tee "$WORK/after.txt"
  echo "--- render delta (bytes) ---"
  awk 'NR==FNR && $1=="RENDER" {b[$2]=$4; bf[$2]=$5; next}
       $1=="RENDER" {a=$4; printf "  %-16s before=%-8s after=%-8s delta=%s   %s -> %s\n", $2, b[$2], a, (a ~ /^[0-9]+$/ && b[$2] ~ /^[0-9]+$/ ? a-b[$2] : "n/a"), bf[$2], $5}' \
    "$WORK/before.txt" "$WORK/after.txt"
  echo "APPLIED. Rollback: ROLLBACK=campaign-port-$ID bash docs/staging-campaign-port/apply-campaign-port.sh"
else
  echo "DRY RUN: nothing written. Re-run with APPLY=1 to install."
fi
