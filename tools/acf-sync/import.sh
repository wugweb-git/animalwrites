#!/bin/sh
# import.sh: SCF sync from the repo JSON to a WordPress site. Dry-run by default. Never deletes.
#
# Usage:
#   sh import.sh dry      <wp-root> <json-dir> [location-map]     report only (default; safe on any site)
#   CONFIRM_HOST=<host> OWNER_YES=1 sh import.sh apply <wp-root> <json-dir> [location-map]
#   sh import.sh rollback <wp-root> <backup-dir>
#
# location-map example for prod: "directoryweb_listing=aw_listing" (prod's listing type is aw_listing).
#
# apply: the host in the site's home URL must equal CONFIRM_HOST, and OWNER_YES=1 must be set. Both are set by a person
# who has the owner's yes. Before anything changes, the acf-* rows are backed up to $HOME/aw-scf-import-<stamp>/ (outside the
# web root). Rollback restores their content and drafts any SCF row the import created (drafts, never deletes).
set -eu

MODE=${1:-}
WP=${2:-}
ARG3=${3:-}
ARG4=${4:-}
die() { printf 'ERROR: %s\n' "$*" >&2; exit 1; }
[ -n "$MODE" ] && [ -n "$WP" ] || die "usage: import.sh dry|apply|rollback <wp-root> ..."
case "$WP" in *public_html*) ;; *) die "expected the web root (public_html) as <wp-root>: $WP" ;; esac
WPC="wp --path=$WP"
SCRIPT_DIR=$(CDPATH= cd -- "$(dirname -- "$0")" && pwd)
PFX=$($WPC eval 'global $wpdb; echo $wpdb->prefix;' 2>/dev/null | tail -1)
HOST=$($WPC option get home 2>/dev/null | sed 's#^https\{0,1\}://##; s#/.*##')
[ -n "$HOST" ] || die "could not read the site home"

run_sync() {  # $1 = mode, $2 = json dir, $3 = location map
  ACF_SRC="$2" ACF_MODE="$1" ACF_LOCATION_MAP="${3:-}" $WPC eval-file "$SCRIPT_DIR/acf-sync.php"
}

case "$MODE" in
dry)
  run_sync dry "$ARG3" "$ARG4"
  echo "DRY RUN. Nothing was changed. To apply: CONFIRM_HOST=$HOST OWNER_YES=1 sh import.sh apply $WP $ARG3 $ARG4"
  ;;

apply)
  [ "${OWNER_YES:-}" = "1" ] || die "apply needs OWNER_YES=1 (the owner's yes). Dry-run is the default."
  [ "${CONFIRM_HOST:-}" = "$HOST" ] || die "CONFIRM_HOST must equal this site's host ($HOST). Stop."
  STAMP=$(date +%Y%m%d-%H%M%S)
  BK="$HOME/aw-scf-import-$STAMP"
  case "$BK" in *public_html*) die "backup path is under the web root: $BK" ;; esac
  mkdir -p "$BK/rows" && chmod 700 "$BK"
  printf '%s\n' "$HOST" > "$BK/HOST"
  # Backup: every acf-* row (content and title), plus the list of IDs before the change.
  $WPC db query "SELECT ID, post_type, post_title, post_name, post_status, post_excerpt FROM ${PFX}posts WHERE post_type IN ('acf-field-group','acf-field','acf-post-type','acf-taxonomy') ORDER BY ID" > "$BK/rows-before.tsv" 2>&1 || die "backup query failed"
  for id in $(awk -F'\t' 'NR>1 {print $1}' "$BK/rows-before.tsv"); do
    $WPC post get "$id" --field=post_content > "$BK/rows/$id.content" 2>/dev/null || true
  done
  awk -F'\t' 'NR>1 {print $1}' "$BK/rows-before.tsv" > "$BK/ids-before.txt"
  printf '%s\n' "$BK" > "$BK/BACKUP_DIR"
  echo "backup (outside the web root): $BK"
  run_sync apply "$ARG3" "$ARG4" || { echo "apply failed; the change is partial. Roll back: sh import.sh rollback $WP $BK"; exit 1; }
  # IDs created by the import, for rollback.
  $WPC db query "SELECT ID FROM ${PFX}posts WHERE post_type IN ('acf-field-group','acf-field','acf-post-type','acf-taxonomy') ORDER BY ID" 2>/dev/null | awk 'NR>1 {print $1}' > "$BK/ids-after.txt"
  comm -13 "$BK/ids-before.txt" "$BK/ids-after.txt" | sort -u > "$BK/created.txt" || true
  echo "created rows (to draft on rollback): $(wc -l < "$BK/created.txt" | tr -d ' ')"
  echo "APPLIED. Roll back with: sh import.sh rollback $WP $BK"
  ;;

rollback)
  BK=${ARG3:-}
  [ -n "$BK" ] && [ -d "$BK/rows" ] || die "rollback needs the backup folder (the one printed by apply)"
  while IFS= read -r id; do
    [ -n "$id" ] || continue
    [ -f "$BK/rows/$id.content" ] && $WPC post update "$id" "$BK/rows/$id.content" >/dev/null
  done < "$BK/ids-before.txt"
  while IFS= read -r id; do
    [ -n "$id" ] || continue
    $WPC post update "$id" --post_status=draft >/dev/null
  done < "$BK/created.txt"
  echo "ROLLED BACK from $BK: content restored, created SCF rows set to draft (none deleted)"
  ;;

*) die "unknown mode: $MODE (dry|apply|rollback)" ;;
esac
