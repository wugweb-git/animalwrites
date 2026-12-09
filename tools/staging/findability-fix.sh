#!/usr/bin/env bash
# Findability fix for STAGING ONLY (staging.animalwrites.in). Dry run by default.
#   Dry run (default): backs up the affected pages on the server and prints the plan. Changes nothing.
#   Apply:             APPLY=1 bash tools/staging/findability-fix.sh
#   Rollback:          ROLLBACK=<backup-dir-name> bash tools/staging/findability-fix.sh
# Uses the same SSH host as the other staging tools. Refuses to run on any host other than staging.
set -euo pipefail

HOST="${AW_SSH_HOST:-u544169507@46.28.45.135}"
PORT="${AW_SSH_PORT:-65002}"
KEY="${AW_SSH_KEY:-$HOME/.ssh/hostinger_aw}"
SITE="domains/staging.animalwrites.in/public_html"
STAMP="$(date +%Y%m%d-%H%M%S)"
BACKUP_DIR="backups/findability-${STAMP}"
PAGES="home opportunities press-coverage"

run() { ssh -i "$KEY" -p "$PORT" -o ConnectTimeout=20 "$HOST" "cd ~/$SITE && $1"; }

# 0. Guard: must be the staging site.
run 'test "$(wp option get home)" = "https://staging.animalwrites.in" || { echo "NOT STAGING, stop"; exit 1; }'

if [ -n "${ROLLBACK:-}" ]; then
  echo "Rolling back from backups/${ROLLBACK} ..."
  run "for f in backups/${ROLLBACK}/*.html; do slug=\$(basename \"\$f\" .html); id=\$(wp post list --post_type=page --name=\"\$slug\" --field=ID | head -1); [ -n \"\$id\" ] && wp post update \"\$id\" \"\$f\" && echo \"restored \$slug (#\$id)\"; done"
  exit 0
fi

# 1. Backup (always, even on dry run): post_content of each affected page, plus a full DB export of posts.
run "mkdir -p ${BACKUP_DIR} && for s in ${PAGES}; do id=\$(wp post list --post_type=page --name=\"\$s\" --field=ID | head -1); wp post get \"\$id\" --field=post_content > ${BACKUP_DIR}/\$s.html; echo \"backed up \$s (#\$id) \$(wc -c < ${BACKUP_DIR}/\$s.html) bytes\"; done; wp db export ${BACKUP_DIR}/db.sql --add-drop-table --quiet && echo \"db exported\""

# 2. The plan (printed for review; the change itself is made in the editor, see docs/findability-fix-staging.md).
cat <<PLAN

PLAN (staging only, backup in ${BACKUP_DIR}):
  a. Home: add one link group to /opportunities/ and /press-coverage/ (existing core/buttons block, placed after the
     Library section). Both pages are missing from the home page today.
  b. Press (/press-coverage/): add a link to the Library (/library/) and to News (/news/) using the existing
     core/buttons block; today the page links only to itself.
  c. Opportunities (/opportunities/): add a link to /volunteer/ and to /directory/ (Register as a volunteer).
  No nav change: the menu is an automatic page list, so Opportunities and Media & PR already appear in it.

PLAN
if [ "${APPLY:-0}" != "1" ]; then
  echo "DRY RUN. Nothing changed. To apply: APPLY=1 bash tools/staging/findability-fix.sh"
  exit 0
fi

echo "APPLY requested. The block insertions are not automated: place them in the block editor on staging, then re-run the"
echo "render check in docs/findability-fix-staging.md. Backup is in ${BACKUP_DIR} for rollback."
