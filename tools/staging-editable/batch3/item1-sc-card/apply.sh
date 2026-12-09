#!/usr/bin/env bash
# Batch 3, item 1: Supreme Court card reads its text from campaign meta; the date is removed from the text.
# Dry run by default. Staging only, over SSH. No PR (owner's standing rule for this work, per the staging audit session).
#   bash apply.sh                  dry run: read-only check and the current card output
#   bash apply.sh --apply          back up outside the web root, php -l, replace home.php, render check (auto-restores on failure)
#   bash apply.sh --rollback DIR   restore home.php from a backup dir on the server
set -euo pipefail
HERE="$(cd "$(dirname "$0")" && pwd)"; P="$HERE/payload"
MODE="dry"; RB=""
case "${1:-}" in --apply) MODE="apply" ;; --rollback) MODE="rollback"; RB="${2:?server backup dir}" ;; "") ;; *) echo "usage: $0 [--apply | --rollback DIR]" >&2; exit 2 ;; esac
: "${SSH_TARGET:?set SSH_TARGET}"; : "${SSH_PORT:?set SSH_PORT}"; : "${SSH_KEY:?set SSH_KEY}"
# The payload must be the reviewed file (its hash is recorded in payload/payload-sha256.txt).
[ "$(sha256sum "$P/home.php" | cut -c1-64)" = "$(cut -c1-64 "$P/payload-sha256.txt")" ] || { echo "ABORT: payload/home.php does not match its reviewed hash" >&2; exit 1; }
ssh_run() { ssh -o LogLevel=ERROR -i "$SSH_KEY" -p "$SSH_PORT" "$SSH_TARGET" "$@"; }
TS="$(date +%Y%m%d-%H%M%S)"; BK="batch3-item1-$TS"
echo "== mode: $MODE"
if [ "$MODE" = "rollback" ]; then ssh_run "bash -s -- $RB" < "$P/remote-rollback.sh"; echo "== done (rollback)"; exit 0; fi
if [ "$MODE" = "dry" ]; then
  echo "== read-only check (nothing changed):"
  ssh_run "bash -s" < "$P/remote-check.sh"
  echo "== plan: replace includes/home.php with payload/home.php ($(wc -l < "$P/home.php" | tr -d ' ') lines); expected current sha in payload/expected-before.sha256"
  echo "   backup would go to ~/aw-backups/$BK on the server"
  echo "== done (dry)"; exit 0
fi
ssh_run "mkdir -p \$HOME/aw-backups/$BK"
ssh_run "cat > \$HOME/aw-backups/$BK/home-new.php" < "$P/home.php"
ssh_run "cat > \$HOME/aw-backups/$BK/expected-before.sha256" < "$P/expected-before.sha256"
ssh_run "bash -s -- \$HOME/aw-backups/$BK" < "$P/remote-apply.sh"
echo "== done (apply). Server backup: ~/aw-backups/$BK. Rollback: bash apply.sh --rollback ~/aw-backups/$BK"
