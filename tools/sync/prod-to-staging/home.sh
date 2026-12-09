#!/usr/bin/env bash
# Home-only prod -> staging sync (page 57). Run on the Hostinger server. Production is only read.
#
#   bash home.sh plan                 # dry run (default): writes home-HASH.json and home-HASH.md
#   bash home.sh backup HASH          # targeted mysqldump of staging page 57 (post row + all its postmeta)
#   bash home.sh apply  HASH          # refuses unless a fresh plan still has HASH and backup-home-HASH.sql exists
#   bash home.sh verify               # checks the live staging Home renders the expected markers (read-only)
#
# Output goes to $AW_SYNC_OUT (default ~/aw-sync/state).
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

export AW_SRC_DB_HOST="$(cfg "$PROD_ROOT" DB_HOST)"
export AW_SRC_DB_NAME="$(cfg "$PROD_ROOT" DB_NAME)"
export AW_SRC_DB_USER="$(cfg "$PROD_ROOT" DB_USER)"
export AW_SRC_DB_PASSWORD="$(cfg "$PROD_ROOT" DB_PASSWORD)"

case "$MODE" in
  plan)
    wp --path="$STAGING_ROOT" eval-file "$HERE/home.php" "out=$OUT" ;;
  backup)
    H="${2:?usage: home.sh backup HASH}"
    [ -f "$OUT/home-$H.json" ] || { echo "No home-$H.json: run plan first."; exit 1; }
    U="$(cfg "$STAGING_ROOT" DB_USER)"; HOST="$(cfg "$STAGING_ROOT" DB_HOST)"; DB="$(cfg "$STAGING_ROOT" DB_NAME)"
    export MYSQL_PWD="$(cfg "$STAGING_ROOT" DB_PASSWORD)"
    F="$OUT/backup-home-$H.sql"
    {
      echo "-- aw home-only sync backup, plan $H, $(date -u +%FT%TZ)"
      mysqldump -u "$U" -h "$HOST" --single-transaction --skip-triggers --no-create-info --skip-extended-insert --replace "$DB" wp_posts --where="ID=57"
      mysqldump -u "$U" -h "$HOST" --single-transaction --skip-triggers --no-create-info --skip-extended-insert --replace "$DB" wp_postmeta --where="post_id=57"
    } > "$F"
    unset MYSQL_PWD
    N="$(grep -c '^REPLACE INTO `wp_posts`' "$F" || true)"
    if [ "$N" -ne 1 ]; then echo "Backup has $N wp_posts rows, expected 1: NOT safe to apply."; mv "$F" "$F.bad"; exit 1; fi
    echo "Backup $F: $(du -h "$F" | cut -f1), postmeta rows: $(grep -c '^REPLACE INTO `wp_postmeta`' "$F" || true)" ;;
  apply)
    H="${2:?usage: home.sh apply HASH}"
    wp --path="$STAGING_ROOT" eval-file "$HERE/home.php" "out=$OUT" "expect=$H"
    wp --path="$STAGING_ROOT" cache flush --quiet || true
    wp --path="$STAGING_ROOT" litespeed-purge all --quiet 2>/dev/null || true ;;
  verify)
    for m in 'aw-ed-news' 'Animal Writes — yes' 'Find help near you'; do
      echo "$(curl -s https://staging.animalwrites.in/ | grep -c "$m") x '$m' on staging Home"
    done ;;
  *) echo "usage: home.sh plan|backup HASH|apply HASH|verify"; exit 1 ;;
esac
