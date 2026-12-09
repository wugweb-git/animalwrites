#!/bin/sh
# scf-groups-dump.sh: READ-ONLY export of SCF field groups, fields and post-type/taxonomy definitions from staging, for the
# consolidation plan. Writes only to $HOME/aw-scf-dump-<stamp>/ (outside the web root). Runs SELECT queries and wp list only.
#
# Usage: sh scf-groups-dump.sh <wp-root>
set -eu
WP=${1:-}
die() { printf 'ERROR: %s\n' "$*" >&2; exit 1; }
[ -n "$WP" ] || die "usage: scf-groups-dump.sh <wp-root>"
case "$WP" in *public_html*) ;; *) die "expected the web root (public_html) as <wp-root>: $WP" ;; esac
WPC="wp --path=$WP"
home=$($WPC option get home 2>/dev/null || echo none)
case "$home" in https://staging.animalwrites.in*) ;; *) die "not staging (home=$home). Stop." ;; esac
PFX=$($WPC eval 'global $wpdb; echo $wpdb->prefix;' 2>/dev/null | tail -1)
STAMP=$(date +%Y%m%d-%H%M%S)
OUT="$HOME/aw-scf-dump-$STAMP"
case "$OUT" in *public_html*) die "output under the web root: $OUT" ;; esac
mkdir -p "$OUT" && chmod 700 "$OUT"
for t in acf-field-group acf-field acf-post-type acf-taxonomy; do
  $WPC db query "SELECT ID, post_parent, post_title, post_name, post_status, post_excerpt, post_content FROM ${PFX}posts WHERE post_type='$t' ORDER BY ID" > "$OUT/$t.tsv" 2>&1 || die "query failed for $t"
  echo "$t rows: $(($(wc -l < "$OUT/$t.tsv") - 1))"
done
$WPC eval '$g = acf_get_field_groups(); foreach ( $g as $grp ) { $f = acf_get_fields( $grp ); printf( "%s\t%s\t%d\t%s\n", $grp["key"], $grp["title"], count( $f ?: array() ), wp_json_encode( $grp["location"] ) ); }' > "$OUT/groups-loaded.tsv" 2>&1 || true
echo "written (outside the web root): $OUT"
