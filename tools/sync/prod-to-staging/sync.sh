#!/usr/bin/env bash
# Prod -> staging CONTENT sync (Animal Writes). Run on the Hostinger server. Production is only read.
#
#   bash sync.sh plan                 # dry run (default): writes report-HASH.md, actions-HASH.tsv, touch-HASH.ids, plan-HASH.json
#   bash sync.sh backup HASH          # targeted mysqldump of every staging row the plan would change (+ term tables)
#   bash sync.sh apply  HASH          # refuses unless the plan still has HASH and backup-HASH.sql exists
#   bash sync.sh verify               # a fresh plan: expect adds=0 updates=0 files=0 terms=0
# fix-manual-refs is ON by default: prod IDs inside the two hand-synced campaigns (38079, 31896) are rewritten to the remapped IDs.
# Pass "no-fix-manual-refs" after the mode to skip that.
#
# Output goes to $AW_SYNC_OUT (default ~/aw-sync/state). Rollback of an apply: see README.md.
set -euo pipefail
HERE="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PROD_ROOT="${PROD_ROOT:-$HOME/domains/animalwrites.in/public_html}"
STAGING_ROOT="${STAGING_ROOT:-$HOME/domains/staging.animalwrites.in/public_html}"
OUT="${AW_SYNC_OUT:-$HOME/aw-sync/state}"
MODE="${1:-plan}"
mkdir -p "$OUT"

cfg() { wp --path="$1" config get "$2" --skip-plugins --skip-themes; }
[ "$(cfg "$PROD_ROOT" DB_NAME)" != "$(cfg "$STAGING_ROOT" DB_NAME)" ] || { echo "prod and staging share a database; stop."; exit 1; }
case "$(wp --path="$STAGING_ROOT" --skip-plugins --skip-themes option get home)" in
  *staging.*) ;;
  *) echo "STAGING_ROOT is not the staging site; stop."; exit 1 ;;
esac

export AW_SRC_ROOT="$PROD_ROOT"
export AW_SRC_DB_HOST="$(cfg "$PROD_ROOT" DB_HOST)"
export AW_SRC_DB_NAME="$(cfg "$PROD_ROOT" DB_NAME)"
export AW_SRC_DB_USER="$(cfg "$PROD_ROOT" DB_USER)"
export AW_SRC_DB_PASSWORD="$(cfg "$PROD_ROOT" DB_PASSWORD)"
EXTRA=()
for a in "${@:2}"; do [ "$a" = no-fix-manual-refs ] && EXTRA+=(no-fix-manual-refs); done
# The site's own code runs (plugins register the taxonomies the plan checks). The staging guard blocks mail and
# outside requests; WP cron is off on staging.
run() { wp --path="$STAGING_ROOT" eval-file "$HERE/sync.php" "$@" ${EXTRA[@]+"${EXTRA[@]}"}; }

case "$MODE" in
  plan|verify)
    run plan "out=$OUT"
    ;;
  tables)
    # Plugin and non-core tables: inventory, classes, dry-run counts. Plan only, nothing is written.
    wp --path="$STAGING_ROOT" eval-file "$HERE/tables.php" "out=$OUT"
    ;;
  backup)
    H="${2:?usage: sync.sh backup HASH}"
    [ -f "$OUT/touch-$H.ids" ] || { echo "No touch-$H.ids: run plan first."; exit 1; }
    U="$(cfg "$STAGING_ROOT" DB_USER)"; HOST="$(cfg "$STAGING_ROOT" DB_HOST)"; DB="$(cfg "$STAGING_ROOT" DB_NAME)"
    export MYSQL_PWD="$(cfg "$STAGING_ROOT" DB_PASSWORD)"
    IDS="$(grep -E '^[0-9]+$' "$OUT/touch-$H.ids" | paste -sd, - || true)"; IDS="${IDS:-0}"
    F="$OUT/backup-$H.sql"
    {
      echo "-- aw prod->staging sync backup, plan $H, $(date -u +%FT%TZ). Rows the apply UPDATES (adds are rolled back by _aw_sync_prod_id)."
      mysql -u "$U" -h "$HOST" "$DB" -N -e "SELECT CONCAT('-- AUTO_INCREMENT wp_posts=',AUTO_INCREMENT) FROM information_schema.TABLES WHERE TABLE_SCHEMA='$DB' AND TABLE_NAME='wp_posts'; SELECT CONCAT('-- AUTO_INCREMENT wp_terms=',AUTO_INCREMENT) FROM information_schema.TABLES WHERE TABLE_SCHEMA='$DB' AND TABLE_NAME='wp_terms';"
      mysqldump -u "$U" -h "$HOST" --single-transaction --skip-triggers --no-create-info --skip-extended-insert --replace "$DB" wp_posts --where="ID IN ($IDS)"
      mysqldump -u "$U" -h "$HOST" --single-transaction --skip-triggers --no-create-info --skip-extended-insert --replace "$DB" wp_postmeta --where="post_id IN ($IDS)"
      mysqldump -u "$U" -h "$HOST" --single-transaction --skip-triggers --no-create-info --skip-extended-insert --replace "$DB" wp_term_relationships --where="object_id IN ($IDS)"
      mysqldump -u "$U" -h "$HOST" --single-transaction --skip-triggers --replace "$DB" wp_terms wp_term_taxonomy wp_termmeta
    } > "$F"
    unset MYSQL_PWD
    N_UPD="$(grep -cE '^[0-9]+$' "$OUT/touch-$H.ids" || true)"
    N_POSTS="$(grep -o '^REPLACE INTO `wp_posts`' "$F" | wc -l)"
    N_TT="$(grep -c 'REPLACE INTO `wp_term_taxonomy`' "$F" || true)"
    echo "Backup $F: $(du -h "$F" | cut -f1); wp_posts rows: $N_POSTS of $N_UPD to update; postmeta rows: $(grep -c '^REPLACE INTO `wp_postmeta`' "$F" || true); term_taxonomy statements: $N_TT"
    if [ "$N_TT" -lt 1 ] || [ "$N_POSTS" -ne "$N_UPD" ]; then
      echo "Backup looks empty: NOT safe to apply."; mv "$F" "$F.bad"; exit 1
    fi
    ;;
  apply)
    H="${2:?usage: sync.sh apply HASH}"
    run apply "out=$OUT" "expect=$H"
    wp --path="$STAGING_ROOT" cache flush --quiet || true
    wp --path="$STAGING_ROOT" litespeed-purge all --quiet 2>/dev/null || true
    ;;
  *) echo "usage: sync.sh plan|tables|backup HASH|apply HASH|verify [fix-manual-refs]"; exit 1 ;;
esac
