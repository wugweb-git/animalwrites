#!/usr/bin/env bash
# Import staging wp_blocks (shipped data only) into one WordPress site over ssh. Run from the repo root.
#   Dry run (default): prints what would change. Changes nothing.
#   Apply:             APPLY=1 bash tools/blocks-import/apply-blocks-import.sh
#   Rollback:          ROLLBACK=<backup-file-name-in-backup-dir> bash tools/blocks-import/apply-blocks-import.sh
# Set AW_SSH_HOST, AW_SSH_PORT, AW_SSH_KEY, AW_SITE_DIR (the WordPress root on the server).
set -euo pipefail

HOST="${AW_SSH_HOST:?set AW_SSH_HOST}"
PORT="${AW_SSH_PORT:-22}"
KEY="${AW_SSH_KEY:-$HOME/.ssh/id_ed25519}"
SITE="${AW_SITE_DIR:?set AW_SITE_DIR to the WordPress root on the server}"
KIT="$(cd "$(dirname "$0")" && pwd)"
STAMP="$(date +%Y%m%d-%H%M%S)"
WORK="aw-backups/blocks-import-${STAMP}"
SSH=(ssh -i "$KEY" -p "$PORT" -o ConnectTimeout=20 "$HOST")
PAYLOAD=$(tar -czf - -C "$KIT" import-blocks.php manifest.json blocks | base64 | tr -d '\n')

if [ -n "${ROLLBACK:-}" ]; then
  MODE=rollback; BK="aw-backups/${ROLLBACK}"
elif [ "${APPLY:-0}" = "1" ]; then
  MODE=apply; BK="${WORK}/backup.json"
else
  MODE=dry-run; BK=""
fi

"${SSH[@]}" "SITE='$SITE' WORK='$WORK' PAYLOAD='$PAYLOAD' MODE='$MODE' BK='$BK' bash -s" <<'REMOTE'
set -e
cd ~/"$SITE"
test -f wp-config.php || { echo "no wp-config.php in $SITE"; exit 1; }
if [ "$MODE" = "rollback" ]; then
  test -f ~/"$BK" || { echo "no backup ~/$BK"; exit 1; }
fi
mkdir -p ~/"$WORK"
printf '%s' "$PAYLOAD" | base64 -d | tar -xz -C ~/"$WORK"
if [ "$MODE" = "dry-run" ]; then
  IMPORT_MODE=dry-run wp eval-file ~/"$WORK"/import-blocks.php
elif [ "$MODE" = "apply" ]; then
  mkdir -p ~/aw-backups
  IMPORT_MODE=apply IMPORT_BACKUP=~/"$BK" wp eval-file ~/"$WORK"/import-blocks.php
  echo "backup: ~/$BK"
else
  IMPORT_MODE=rollback IMPORT_BACKUP=~/"$BK" wp eval-file ~/"$WORK"/import-blocks.php
fi
REMOTE
