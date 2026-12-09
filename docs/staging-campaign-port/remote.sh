#!/usr/bin/env bash
# Runs ON STAGING (piped to bash -s by apply-campaign-port.sh). Never run it on a live site.
# Env: SITE_DIR  TH (theme folder, flat)  MODE (plan | apply | rollback)  STAGE_ID  BK (backup dir, relative to ~)
# Package layout (uploaded by the orchestrator to ~/aw-stage/$STAGE_ID/pkg):
#   files/<target>      the PR's version of every file (flat target path)
#   patches/NNN.diff    the PR's own hunks for files that exist on live (base = origin/wordpress-dev)
#   plan.txt            target<TAB>base(LIVE|NEW)<TAB>patch-name-or-dash
# Per file: NEW (absent on staging, installed whole), SAME (identical), PATCH (staging copy + PR hunks, every
# hunk must anchor with zero fuzz), FAIL (anything else). A single FAIL stops the run before any write.
set -euo pipefail
cd ~/"$SITE_DIR"
test "$(wp option get home)" = "https://staging.animalwrites.in" || { echo "NOT STAGING, stop"; exit 1; }
test -d "$TH" || { echo "theme folder missing: $TH"; exit 1; }

if [ "$MODE" = rollback ]; then
  test -f ~/"$BK/manifest.txt" || { echo "backup incomplete: $BK"; exit 1; }
  while IFS=$'\t' read -r kind target; do
    if [ "$kind" = PATCH ]; then cp -p ~/"$BK/files/$target" "$TH/$target"
    elif [ "$kind" = NEW ]; then rm -f "$TH/$target"; fi
  done < ~/"$BK/manifest.txt"
  wp cache flush >/dev/null 2>&1 || true
  echo "rollback done"
  exit 0
fi

command -v patch >/dev/null || { echo "GNU patch is not installed on staging; nothing written"; exit 1; }
PKG=~/aw-stage/$STAGE_ID/pkg
W=~/aw-stage/$STAGE_ID/work
rm -rf "$W"; mkdir -p "$W"
: > "$PKG/actions.txt"
fail=0
while IFS=$'\t' read -r target base patch; do
  dest="$TH/$target"; src="$PKG/files/$target"; msg=""
  if [ ! -e "$dest" ]; then
    act=NEW; msg="absent on staging: install whole"
  elif cmp -s "$dest" "$src"; then
    act=SAME
  elif [ "$base" = NEW ]; then
    act=FAIL; msg="new in this PR but already on staging with other content"
  else
    mkdir -p "$W/$(dirname "$target")"; cp -p "$dest" "$W/$target"
    prc=0
    out="$(patch -p1 -F0 -d "$W" -i "$PKG/patches/$patch" 2>&1)" || prc=$?
    total="$(grep -c '^@@' "$PKG/patches/$patch" || true)"
    # GNU and BSD patch word their output differently, so judge by exit status and by no FAILED/reject lines.
    if [ "$prc" = 0 ] && ! printf '%s\n' "$out" | grep -q 'FAILED\|reject'; then
      act=PATCH; msg="hunks $total/$total anchored (zero fuzz)"
    else
      act=FAIL; msg="anchor mismatch: not all of $total hunks anchored. $(printf '%s' "$out" | tr '\n' ' ' | cut -c1-240)"
    fi
  fi
  if [ "$act" = NEW ] || [ "$act" = PATCH ]; then
    lintf="$src"; [ "$act" = PATCH ] && lintf="$W/$target"
    case "$target" in *.php) php -l "$lintf" >/dev/null 2>&1 || { act=FAIL; msg="php -l failed"; } ;; esac
  fi
  [ "$act" = FAIL ] && fail=1
  printf '%-5s %s%s\n' "$act" "$target" "${msg:+  ($msg)}"
  printf '%s\t%s\n' "$act" "$target" >> "$PKG/actions.txt"
done < "$PKG/plan.txt"

[ "$fail" = 0 ] || { echo "STOP: a file failed the plan. Nothing was written."; exit 1; }
echo "PLAN OK: $(grep -c '^NEW' "$PKG/actions.txt" || true) new, $(grep -c '^PATCH' "$PKG/actions.txt" || true) patched, $(grep -c '^SAME' "$PKG/actions.txt" || true) same"
if [ "$MODE" != apply ]; then echo "DRY RUN: nothing written"; exit 0; fi

BKD=~/"$BK"
mkdir -p "$BKD/files"
: > "$BKD/manifest.txt"
while IFS=$'\t' read -r act target; do
  case "$act" in
    PATCH)
      mkdir -p "$BKD/files/$(dirname "$target")"; cp -p "$TH/$target" "$BKD/files/$target"
      printf 'PATCH\t%s\n' "$target" >> "$BKD/manifest.txt"
      cp "$W/$target" "$TH/$target" ;;
    NEW)
      mkdir -p "$TH/$(dirname "$target")"
      printf 'NEW\t%s\n' "$target" >> "$BKD/manifest.txt"
      cp "$PKG/files/$target" "$TH/$target" ;;
  esac
done < "$PKG/actions.txt"
wp cache flush >/dev/null 2>&1 || true
echo "APPLIED. backup: $BK  manifest: $(wc -l < "$BKD/manifest.txt" | tr -d ' ') entries"
