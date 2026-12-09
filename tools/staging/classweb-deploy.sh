#!/bin/sh
# classweb-deploy.sh: move the shared taxonomies and the press type into plugin "classweb", on STAGING only.
#
# Usage (run on the staging server, or over SSH from a checkout that has plugins/classweb):
#   sh classweb-deploy.sh apply    <wp-root> [plugin-src]   copy plugin, patch theme and mu-plugin, activate, redirects
#   sh classweb-deploy.sh check    <wp-root>                 taxonomy counts before/after, Classifications menu, press URL, tag redirects
#   sh classweb-deploy.sh rollback <wp-root>                 deactivate classweb, restore every backed-up file, remove the redirects
#
# Safety: refuses unless the site is staging; refuses to apply twice (marker file); every anchor must occur exactly once;
# every patched PHP file must pass php -l or it is restored; per-file backups are kept under <wp-root>/backups/classweb-<stamp>.
# Plugin source is the folder that contains classweb/ (default: ../../plugins relative to this script).
set -eu

MODE=${1:-}
WP=${2:-}
HERE=$(CDPATH= cd -- "$(dirname -- "$0")" && pwd)
SRC=${3:-$HERE/../../plugins}
MARK=""
die() { printf 'ERROR: %s\n' "$*" >&2; exit 1; }
[ -n "$MODE" ] && [ -n "$WP" ] || die "usage: classweb-deploy.sh apply|check|rollback <wp-root> [plugin-src]"
[ -d "$WP/wp-content/themes/kits-by-wugweb" ] || die "not a WordPress root with kits-by-wugweb: $WP"
WPC="wp --path=$WP"
THEME="$WP/wp-content/themes/kits-by-wugweb"
MU="$WP/wp-content/mu-plugins/animalwrites-kits-core"
MARK="$WP/.classweb-applied"
PFX=$($WPC eval 'global $wpdb; echo $wpdb->prefix;' 2>/dev/null | tail -1)

# The site must be staging.
home=$($WPC option get home 2>/dev/null || echo none)
case "$home" in
  https://staging.animalwrites.in*) ;;
  *) die "not staging (home=$home). Stop." ;;
esac

count_in() { grep -cF -- "$2" "$1" 2>/dev/null || true; }
need_once() { n=$(count_in "$1" "$2"); [ "$n" = "1" ] || die "anchor found $n times (want 1) in $1: $2"; }

# Insert $3 before the one line containing $2 (awk -v expands \t and \n).
insert_before() {
  need_once "$1" "$2"
  awk -v a="$2" -v t="$3" 'index($0,a) && !d { print t; d=1 } { print }' "$1" > "$1.cw.tmp" && mv "$1.cw.tmp" "$1"
}
# Insert $3 after the one line containing $2.
insert_after() {
  need_once "$1" "$2"
  awk -v a="$2" -v t="$3" '{ print } index($0,a) && !d { print t; d=1 }' "$1" > "$1.cw.tmp" && mv "$1.cw.tmp" "$1"
}
# Replace the one literal occurrence of $2 with $3.
replace_once() {
  need_once "$1" "$2"
  awk -v o="$2" -v n="$3" '{ i=index($0,o); if (i) { $0 = substr($0,1,i-1) n substr($0,i+length(o)) } print }' "$1" > "$1.cw.tmp" && mv "$1.cw.tmp" "$1"
}
lint() { php -l "$1" >/dev/null 2>&1 || { printf 'php -l failed: %s\n' "$1" >&2; return 1; }; }

case "$MODE" in
apply)
  [ ! -e "$MARK" ] || die "already applied (marker $MARK). Run rollback first."
  [ -d "$SRC/classweb" ] || die "plugin source not found: $SRC/classweb (pass the folder that contains classweb/)"
  STAMP=$(date +%Y%m%d-%H%M%S)
  BK="$WP/backups/classweb-$STAMP"
  mkdir -p "$BK"
  for f in \
    "$THEME/inc/core/taxonomies.php" "$THEME/inc/core/media-groups.php" "$THEME/includes/press.php" \
    "$THEME/content/hubs.php" "$MU/includes/campaign-links.php"; do
    [ -f "$f" ] || die "missing file: $f"
    rel=${f#"$WP/"}
    mkdir -p "$BK/$(dirname -- "$rel")"
    cp -p "$f" "$BK/$rel"
  done
  printf '%s\n' "$BK" > "$BK/BACKUP_DIR"

  # Snapshot before (theme and mu-plugin registrations still active).
  cat > "$BK/snapshot.php" <<'PHP'
<?php
global $wpdb; $p = $wpdb->prefix; $out = array();
foreach ( array( 'kits_place', 'kits_animal', 'kits_source', 'kits_content_type', 'kits_media_group', 'kits_campaign_link' ) as $t ) {
  $tx = get_taxonomy( $t );
  $out[ $t ] = array(
    'exists'  => (bool) $tx,
    'types'   => $tx ? array_values( (array) $tx->object_type ) : array(),
    'terms'   => (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$p}term_taxonomy WHERE taxonomy=%s", $t ) ),
    'objects' => (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$p}term_relationships tr JOIN {$p}term_taxonomy tt ON tt.term_taxonomy_id=tr.term_taxonomy_id WHERE tt.taxonomy=%s", $t ) ),
  );
}
$pt = get_post_type_object( 'aw_press' );
$out['aw_press'] = array( 'exists' => (bool) $pt, 'public' => $pt ? (bool) $pt->public : null, 'published' => (int) wp_count_posts( 'aw_press' )->publish );
echo wp_json_encode( $out ), "\n";
PHP
  $WPC eval-file "$BK/snapshot.php" > "$BK/snapshot-before.json" 2>/dev/null || die "snapshot before failed"

  # 1. Plugin: copy in (keep any previous copy in the backup).
  if [ -d "$WP/wp-content/plugins/classweb" ]; then cp -Rp "$WP/wp-content/plugins/classweb" "$BK/plugin-previous"; fi
  rm -rf "$WP/wp-content/plugins/classweb"
  cp -Rp "$SRC/classweb" "$WP/wp-content/plugins/classweb"
  find "$WP/wp-content/plugins/classweb" -name '*.php' -exec php -l {} \; >/dev/null || die "plugin lint failed"

  # 2. Theme and mu-plugin patches: each anchor must occur exactly once (checked inside the helpers).
  #    a. taxonomies.php: the Classifications menu returns early when classweb builds it.
  insert_after "$THEME/inc/core/taxonomies.php" "\$first = '';" "\t\tif ( function_exists( 'classweb_menu_taxonomies' ) ) { return; } // classweb builds this menu (plugins/classweb)."
  #    b. media-groups.php: skip the registration when classweb registered it.
  replace_once "$THEME/inc/core/media-groups.php" "add_action( 'init', 'kits_media_group_register' );" "add_action( 'init', function () { if ( taxonomy_exists( kits_media_group_taxonomy() ) ) { return; } kits_media_group_register(); } ); // classweb registers it first."
  #    c. press.php: skip the theme registration when classweb registered the type.
  insert_before "$THEME/includes/press.php" "register_post_type(" "\t\tif ( post_type_exists( 'aw_press' ) ) { return; } // classweb registers it (plugins/classweb)."
  #    d. hubs.php: press cards link to their items.
  replace_once "$THEME/content/hubs.php" "( 'aw_press' === \$type ? 'false' : 'true' )" "'true'"
  #    e. mu-plugin campaign-links.php: skip the registration when classweb registered it.
  insert_before "$MU/includes/campaign-links.php" "register_taxonomy(" "\t\tif ( taxonomy_exists( KITS_CAMPAIGN_LINK ) ) { return; } // classweb registers it (plugins/classweb)."

  for f in "$THEME/inc/core/taxonomies.php" "$THEME/inc/core/media-groups.php" "$THEME/includes/press.php" "$THEME/content/hubs.php" "$MU/includes/campaign-links.php"; do
    lint "$f" || { die "lint failed after patch: $f (restore from $BK)"; }
  done

  # 3. Activate the plugin: from here the four theme taxonomies are skipped (plugin registers at priority 4).
  $WPC plugin activate classweb >/dev/null || die "could not activate classweb"

  # 4. Rank Math: include aw_press in the sitemap (the option key was unset on staging).
  $WPC option patch update rank-math-options-sitemap pt_aw_press_sitemap on >/dev/null || die "rank math option failed"

  # 5. Tag 301s (redirects only, no tag is deleted).
  cat > "$BK/redirects.php" <<'PHP'
<?php
global $wpdb; $t = $wpdb->prefix . 'rank_math_redirections'; $now = current_time( 'mysql' );
$map = array(
  '/tag/rule/'        => '/category/laws-rules/',
  '/tag/judgment/'    => '/category/courts-judgments/',
  '/tag/circular/'    => '/category/policy-government/',
  '/tag/notification/'=> '/category/policy-government/',
  '/tag/job/'         => '/opportunities/',
  '/tag/internship/'  => '/opportunities/',
  '/tag/volunteer/'   => '/opportunities/',
  '/tag/fellowship/'  => '/opportunities/',
);
$ids = array();
foreach ( $map as $from => $to ) {
  $have = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $t WHERE sources LIKE %s", '%' . $wpdb->esc_like( $from ) . '%' ) );
  if ( $have ) { echo "skip $from (id $have)\n"; continue; }
  $wpdb->insert( $t, array(
    'sources'     => serialize( array( array( 'pattern' => $from, 'comparison' => 'exact', 'ignore' => '' ) ) ),
    'url_to'      => home_url( $to ),
    'header_code' => '301',
    'hits'        => 0,
    'status'      => 'active',
    'created'     => $now,
    'updated'     => $now,
  ) );
  $ids[] = (string) $wpdb->insert_id;
  echo "added $from -> $to (id {$wpdb->insert_id})\n";
}
$dir = getenv( 'CLASSWEB_BK' );
if ( $dir && $ids ) { file_put_contents( $dir . '/redirect-ids.txt', implode( "\n", $ids ) . "\n" ); }
PHP
  CLASSWEB_BK="$BK" $WPC eval-file "$BK/redirects.php" || die "redirects failed"

  # 6. Snapshot after, and mark applied.
  $WPC eval-file "$BK/snapshot.php" > "$BK/snapshot-after.json" 2>/dev/null || die "snapshot after failed"
  printf '%s\n' "$BK" > "$MARK"
  echo "APPLIED. Backup: $BK"
  echo "Next: sh classweb-deploy.sh check $WP"
  ;;

check)
  [ -f "$MARK" ] || die "not applied (no marker). Nothing to check."
  BK=$(cat "$MARK")
  echo "== taxonomy snapshot, before vs after"
  if [ -f "$BK/snapshot-before.json" ] && [ -f "$BK/snapshot-after.json" ]; then
    if cmp -s "$BK/snapshot-before.json" "$BK/snapshot-after.json"; then echo "identical (types, terms and objects unchanged)"; else echo "DIFFERENT:"; diff "$BK/snapshot-before.json" "$BK/snapshot-after.json" || true; fi
  fi
  echo "== plugin active"; $WPC plugin status classweb | head -3
  echo "== Classifications menu (classweb list)"; $WPC eval 'echo implode( ", ", function_exists( "classweb_menu_taxonomies" ) ? classweb_menu_taxonomies() : array( "NOT LOADED" ) ), "\n";'
  echo "== press: permalink of one item, and that it resolves"
  $WPC eval '$p = get_posts( array( "post_type" => "aw_press", "post_status" => "publish", "numberposts" => 1 ) ); if ( $p ) { $u = get_permalink( $p[0] ); echo $u, " -> id ", url_to_postid( $u ), "\n"; } else { echo "no published press item\n"; }'
  echo "== tag redirects (Rank Math table)"
  $WPC db query "SELECT id, status, header_code, url_to FROM ${PFX}rank_math_redirections WHERE url_to LIKE '%category/laws-rules%' OR url_to LIKE '%/opportunities/%' OR url_to LIKE '%policy-government%' OR url_to LIKE '%courts-judgments%'" 2>/dev/null || echo "query failed"
  echo "== HTTP (staging is login-gated: anonymous requests redirect to wp-login; use AW_COOKIE for a signed-in cookie jar)"
  if [ -n "${AW_COOKIE:-}" ]; then
    for u in https://staging.animalwrites.in/tag/rule/ https://staging.animalwrites.in/press/; do
      printf '%s ' "$u"; curl -s -o /dev/null -w '%{http_code} %{redirect_url}\n' -b "$AW_COOKIE" "$u"
    done
  else
    echo "skipped (set AW_COOKIE to a signed-in cookie file to test /press/<slug>/ and the 301)"
  fi
  ;;

rollback)
  [ -f "$MARK" ] || die "not applied (no marker). Nothing to roll back."
  BK=$(cat "$MARK")
  $WPC plugin deactivate classweb >/dev/null 2>&1 || true
  ids="$BK/redirect-ids.txt"
  if [ -f "$ids" ]; then
    for i in $(cat "$ids"); do $WPC db query "DELETE FROM ${PFX}rank_math_redirections WHERE id=$i" >/dev/null; done
    echo "removed redirects: $(tr '\n' ' ' < "$ids")"
  fi
  $WPC option patch update rank-math-options-sitemap pt_aw_press_sitemap off >/dev/null 2>&1 || true
  for f in "$THEME/inc/core/taxonomies.php" "$THEME/inc/core/media-groups.php" "$THEME/includes/press.php" "$THEME/content/hubs.php" "$MU/includes/campaign-links.php"; do
    rel=${f#"$WP/"}
    cp -p "$BK/$rel" "$f" && echo "restored $rel"
  done
  rm -rf "$WP/wp-content/plugins/classweb"
  if [ -d "$BK/plugin-previous" ]; then cp -Rp "$BK/plugin-previous" "$WP/wp-content/plugins/classweb"; fi
  rm -f "$MARK"
  echo "ROLLED BACK from $BK. Check: taxonomies and press are registered by the theme again (run check-like eval if needed)."
  ;;

*) die "unknown mode: $MODE (apply|check|rollback)" ;;
esac
