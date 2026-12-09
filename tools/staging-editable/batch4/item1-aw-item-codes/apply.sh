#!/usr/bin/env bash
# Batch 4, item 1: aw_item_codes gets its own stand-in (two empty lists) instead of the generic empty-list stub.
# Dry run by default. Staging only, over SSH.
#   bash apply.sh                  dry run: hash checks, the 60-item scan (read-only), nothing changed
#   bash apply.sh --apply          back up, php -l, swap, stand-in check (restores on failure)
#   bash apply.sh --rollback DIR   restore site-shims.php; DIR relative to home, e.g. aw-backups/batch4-item1-<ts>
set -euo pipefail
HERE="$(cd "$(dirname "$0")" && pwd)"; P="$HERE/payload"
MODE="dry"; RB=""
case "${1:-}" in --apply) MODE="apply" ;; --rollback) MODE="rollback"; RB="${2:?backup dir, relative to home}" ;; "") ;; *) echo "usage: $0 [--apply | --rollback DIR]" >&2; exit 2 ;; esac
: "${SSH_TARGET:?set SSH_TARGET}"; : "${SSH_PORT:?set SSH_PORT}"; : "${SSH_KEY:?set SSH_KEY}"
[ "$(sha256sum "$P/site-shims.php" | cut -c1-64)" = "$(cut -c1-64 "$P/payload-sha256.txt")" ] || { echo "ABORT: payload does not match its reviewed hash" >&2; exit 1; }
ssh_run() { ssh -o LogLevel=ERROR -i "$SSH_KEY" -p "$SSH_PORT" "$SSH_TARGET" "$@"; }
TS="$(date +%Y%m%d-%H%M%S)"; BK="batch4-item1-$TS"
echo "== mode: $MODE"
if [ "$MODE" = "rollback" ]; then ssh_run "bash -s -- \$HOME/$RB" < "$P/remote-rollback.sh"; echo "== done (rollback)"; exit 0; fi
if [ "$MODE" = "dry" ]; then
  echo "== read-only: current site-shims.php hash and the 60-item scan"
  ssh_run "cd \$HOME/domains/staging.animalwrites.in/public_html && sha256sum wp-content/themes/kits-by-wugweb/inc/site-shims.php | cut -c1-64" | sed 's/^/   current sha: /'
  echo "   expected:    $(cut -c1-64 "$P/expected-before.sha256")"
  ssh_run "mkdir -p \$HOME/aw-backups/readonly-scan && cat > \$HOME/aw-backups/readonly-scan/scan60.php" < "$P/scan60.php"
  ssh_run "bash -s" < "$P/remote-scan.sh" | sed 's/^/   /'
  echo "== plan: replace inc/site-shims.php with payload/site-shims.php; backup to ~/aw-backups/$BK"
  echo "== done (dry)"; exit 0
fi
ssh_run "mkdir -p \$HOME/aw-backups/$BK"
ssh_run "cat > \$HOME/aw-backups/$BK/site-shims.php.new" < "$P/site-shims.php"
ssh_run "cat > \$HOME/aw-backups/$BK/expected-before.sha256" < "$P/expected-before.sha256"
ssh_run "bash -s -- \$HOME/aw-backups/$BK" < "$P/remote-apply.sh"
echo "== after apply: 60-item scan"; ssh_run "mkdir -p \$HOME/aw-backups/readonly-scan && cat > \$HOME/aw-backups/readonly-scan/scan60.php" < "$P/scan60.php"; ssh_run "bash -s" < "$P/remote-scan.sh" | sed 's/^/   /'
echo "== done (apply). Server backup: ~/aw-backups/$BK. Rollback: bash apply.sh --rollback ~/aw-backups/$BK"
