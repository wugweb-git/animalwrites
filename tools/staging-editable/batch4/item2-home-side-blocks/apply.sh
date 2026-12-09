#!/usr/bin/env bash
# Batch 4, item 2 (native blocks; staging only, over SSH). Home content and the sidebar default card become native
# core blocks (wp_block slugs aw-home-content and aw-side-default-card), rendered through native-blocks.php
# (one render filter file, one require in site.php).
#   bash apply.sh                      dry run, read-only on theme and database
#   bash apply.sh --apply              create the blocks, swap the files, compare (restores on failure)
#   bash apply.sh --rollback DIR       restore the files, remove the filter, set both blocks to draft (DIR relative to home)
set -euo pipefail
HERE="$(cd "$(dirname "$0")" && pwd)"; P="$HERE/payload"
MODE=dry; RB=""
case "${1:-}" in
  --apply) MODE=apply ;;
  --rollback) MODE=rollback; RB="${2:?backup dir, relative to home}"; [[ "$RB" =~ ^aw-backups/[A-Za-z0-9._-]+$ ]] || { echo "ABORT: DIR must look like aw-backups/batch4-item2-<ts>" >&2; exit 2; } ;;
  "") ;;
  *) echo "usage: $0 [--apply | --rollback DIR]" >&2; exit 2 ;;
esac
: "${SSH_TARGET:?set SSH_TARGET}"; : "${SSH_PORT:?set SSH_PORT}"; : "${SSH_KEY:?set SSH_KEY}"
( cd "$P" && shasum -a 256 -c payload-sha256.txt >/dev/null ) || { echo "ABORT: payload does not match its reviewed hashes" >&2; exit 1; }
ssh_run() { ssh -o LogLevel=ERROR -i "$SSH_KEY" -p "$SSH_PORT" "$SSH_TARGET" "$@"; }
FILES=(site.php:site.php.new native-blocks.php:native-blocks.php home.php:home.php.new campaign-tools.php:campaign-tools.php.new home-block.html:home-block.html side-block.html:side-block.html expected-before.sha256:expected-before.sha256 roundtrip.php:roundtrip.php render-check.php:render-check.php compare.php:compare.php home-before.html:home-before.html side-before.html:side-before.html)
upload() {
  local d="$1"; shift
  ssh_run "mkdir -p \$HOME/$d && chmod 700 \$HOME/$d"
  local pair src dst
  for pair in "$@"; do src="${pair%%:*}"; dst="${pair#*:}"; ssh_run "cat > \$HOME/$d/$dst" < "$P/$src"; done
}
TS="$(date +%Y%m%d-%H%M%S)"
echo "== mode: $MODE"
case "$MODE" in
  dry)
    D="aw-backups/batch4-item2-readonly"
    upload "$D" "${FILES[@]}"
    ssh_run "bash -s -- $D" < "$P/remote-dry.sh" | sed 's/^/   /'
    echo "== dry run done: theme and database unchanged" ;;
  apply)
    D="aw-backups/batch4-item2-$TS"
    upload "$D" "${FILES[@]}"
    ssh_run "bash -s -- $D" < "$P/remote-apply.sh" | sed 's/^/   /'
    echo "== apply done. Server backup: ~/$D. Rollback: bash apply.sh --rollback $D" ;;
  rollback)
    ssh_run "bash -s -- $RB" < "$P/remote-rollback.sh" | sed 's/^/   /'
    echo "== rollback done" ;;
esac
