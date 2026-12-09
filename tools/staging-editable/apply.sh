#!/usr/bin/env bash
# Staging batch 2: make hard-coded copy editable. Dry run by default.
#   bash apply.sh                  dry run: read-only checks on staging, prints the plan, changes nothing
#   bash apply.sh --apply          back up on the server, then apply
#   bash apply.sh --rollback DIR   restore from a backup dir on the server (path as printed by --apply)
#
# Needs SSH_TARGET=user@host, SSH_PORT and SSH_KEY in the environment; nothing is hard-coded here.
# Backups: $HOME/aw-backups/batch2-<timestamp> on the server, outside the web root.
set -euo pipefail
HERE="$(cd "$(dirname "$0")" && pwd)"; P="$HERE/payload"
MODE="dry"; RB=""
case "${1:-}" in
  --apply) MODE="apply" ;;
  --rollback) MODE="rollback"; RB="${2:?backup dir on the server}" ;;
  "") ;;
  *) echo "usage: $0 [--apply | --rollback <server-backup-dir>]" >&2; exit 2 ;;
esac
: "${SSH_TARGET:?set SSH_TARGET=user@host}"; : "${SSH_PORT:?set SSH_PORT}"; : "${SSH_KEY:?set SSH_KEY}"
ssh_run() { ssh -o LogLevel=ERROR -i "$SSH_KEY" -p "$SSH_PORT" "$SSH_TARGET" "$@"; }
TS="$(date +%Y%m%d-%H%M%S)"
echo "== mode: $MODE"

if [ "$MODE" = "rollback" ]; then
  ssh_run "bash -s -- $RB" < "$P/remote-rollback.sh"
  echo "== done (rollback)"; exit 0
fi

echo "== 0. read-only checks on staging"
ssh_run "bash -s" < "$P/remote-check.sh"

if [ "$MODE" = "dry" ]; then
  echo "== plan (dry run, nothing written):"
  echo "   1. parts/footer.html <- payload/footer-part.html ($(wc -c < "$P/footer-part.html" | tr -d ' ') bytes)"
  echo "   2. includes/footer-inline.php <- payload/footer-inline.php; one require after the robots-tags line in site.php"
  echo "   3. patterns/help-now.php: Inserter: yes -> no"
  echo "   4. banners: no change (see README)"
  echo "   backup dir on the server would be: ~/aw-backups/batch2-$TS"
  echo "== done (dry)"; exit 0
fi

echo "== apply: backups, uploads, edits"
ssh_run "mkdir -p \$HOME/aw-backups/batch2-$TS"
ssh_run "cat > \$HOME/aw-backups/batch2-$TS/new-footer.html" < "$P/footer-part.html"
ssh_run "cat > \$HOME/aw-backups/batch2-$TS/footer-inline.php" < "$P/footer-inline.php"
ssh_run "bash -s -- \$HOME/aw-backups/batch2-$TS" < "$P/remote-edit.sh"
echo "== done (apply). Server backup: ~/aw-backups/batch2-$TS"
echo "   rollback: bash apply.sh --rollback ~/aw-backups/batch2-$TS   (remote \$HOME expands on the server)"
