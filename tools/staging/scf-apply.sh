#!/bin/sh
# scf-apply.sh: STAGING ONLY. SCF consolidation for our own types (campaign 7->1, library 2->1, press and linked campaigns
# from Local JSON into the DB) and kits_media_type as an SCF taxonomy with prod's terms. Runs scf-apply.php.
#
# Usage:
#   sh scf-apply.sh dry      <wp-root>     plan + read-only samples. Default. Writes nothing.
#   SCF_OUT=<backup folder of the apply> sh scf-apply.sh verify <wp-root>
#                                          read-only check of the current state against that backup (its own wp process).
#   OWNER_YES=1 CONFIRM_HOST=<site host> [SCF_PROD_TAX=<acf-taxonomy-kits_media_type.json> SCF_TERMS=<prod terms.json>] \
#     (item 5 is optional: leave both unset to skip kits_media_type) \
#     sh scf-apply.sh apply <wp-root>     backup first; apply writes, then verify runs in a separate wp process.
#                                          If either fails it rolls back by itself.
#   SCF_OUT=<backup folder> sh scf-apply.sh rollback <wp-root>
#
# Backup: $HOME/aw-scf-apply-<stamp>/ (outside public_html): acf-rows.json (the acf-field-group, acf-field and acf-taxonomy
# rows as they were), acf-json/ (the theme's Local JSON as it was), samples-before/after.json, terms-created.json.
set -eu

MODE=${1:-dry}
WP=${2:-}
die() { printf 'ERROR: %s\n' "$*" >&2; exit 1; }
[ -n "$WP" ] || die "usage: scf-apply.sh dry|verify|apply|rollback <wp-root>"
case "$WP" in *public_html*) ;; *) die "expected the web root (public_html) as <wp-root>: $WP" ;; esac
WPBIN=$(command -v wp) || die "wp not found"
HERE=$(CDPATH= cd -- "$(dirname -- "$0")" && pwd)
[ -f "$HERE/scf-apply.php" ] || die "missing $HERE/scf-apply.php"

home=$(cd "$WP" && php "$WPBIN" --user=1 option get home 2>/dev/null || echo none)
case "$home" in https://staging.animalwrites.in*) ;; *) die "not staging (home=$home). Stop." ;; esac
HOST=$(printf '%s' "$home" | sed 's|https://||; s|/.*||')

STAMP=$(date +%Y%m%d-%H%M%S)
OUT=${SCF_OUT:-$HOME/aw-scf-apply-$STAMP}
case "$OUT" in *public_html*) die "backup folder is under the web root: $OUT" ;; esac

run() { # $1 = SCF_MODE
  (cd "$WP" && SCF_MODE=$1 SCF_OUT="$OUT" SCF_PROD_TAX="${SCF_PROD_TAX:-}" SCF_TERMS="${SCF_TERMS:-}" SCF_SKIP="${SCF_SKIP:-}" php "$WPBIN" --user=1 eval-file "$HERE/scf-apply.php")
}

case "$MODE" in
dry)
  run dry
  ;;

verify)
  [ -n "${SCF_OUT:-}" ] || die "verify needs SCF_OUT=<the backup folder of the apply>"
  [ -f "$SCF_OUT/samples-before.json" ] && [ -f "$SCF_OUT/expected.json" ] || die "no apply backup in $SCF_OUT"
  OUT=$SCF_OUT
  run verify
  ;;

apply)
  [ "${OWNER_YES:-}" = 1 ] || die "apply needs OWNER_YES=1 (the owner's yes)"
  [ "${CONFIRM_HOST:-}" = "$HOST" ] || die "CONFIRM_HOST must be $HOST"
  # Item 5 (kits_media_type) is optional: without SCF_PROD_TAX the apply skips it. If it is set, its files must exist.
  if [ -n "${SCF_PROD_TAX:-}" ]; then
    [ -f "$SCF_PROD_TAX" ] || die "SCF_PROD_TAX is set but is not a file: $SCF_PROD_TAX"
    [ -f "${SCF_TERMS:-/nonexistent}" ] || die "SCF_PROD_TAX is set, so SCF_TERMS must point to prod's kits_media_type terms JSON"
  fi
  [ ! -e "$OUT" ] || die "backup folder already exists: $OUT"
  mkdir -p "$OUT" && chmod 700 "$OUT"
  cp "$HERE/scf-apply.php" "$OUT/scf-apply.php"
  if run apply >"$OUT/apply.log" 2>&1 && run verify >"$OUT/verify.log" 2>&1; then
    cat "$OUT/apply.log"
    cat "$OUT/verify.log"
    echo "APPLIED and VERIFIED (verify ran in its own wp process). Backup (outside the web root): $OUT"
  else
    cat "$OUT/apply.log"
    [ -f "$OUT/verify.log" ] && cat "$OUT/verify.log"
    echo "Apply or verify failed. Rolling back from $OUT"
    if (cd "$WP" && SCF_MODE=rollback SCF_OUT="$OUT" php "$WPBIN" --user=1 eval-file "$HERE/scf-apply.php"); then
      die "rolled back; see $OUT/apply.log and $OUT/verify.log"
    fi
    die "rollback also failed; restore by hand from $OUT"
  fi
  ;;

rollback)
  [ -n "${SCF_OUT:-}" ] || die "rollback needs SCF_OUT=<the backup folder>"
  [ -f "$SCF_OUT/acf-rows.json" ] || die "no backup in $SCF_OUT"
  (cd "$WP" && SCF_MODE=rollback SCF_OUT="$SCF_OUT" php "$WPBIN" --user=1 eval-file "$HERE/scf-apply.php")
  ;;

*) die "unknown mode: $MODE (dry|verify|apply|rollback)" ;;
esac
