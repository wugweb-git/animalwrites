#!/bin/sh
# press-public-deploy.sh: make the press type public through SCF, add the tag-noindex include, the press item template,
# the press card link, the Rank Math sitemap option and the tag 301s. STAGING ONLY.
#
# Usage:
#   sh press-public-deploy.sh apply    <wp-root> <repo-theme-dir>   (repo-theme-dir = themes/kits-by-wugweb of a checkout)
#   sh press-public-deploy.sh check    <wp-root>
#   sh press-public-deploy.sh rollback <wp-root>
#
# Safety: refuses unless the site is staging; refuses to apply twice (marker in $HOME, not the web root); every anchor must
# occur exactly once; every PHP file is linted; backups go to $HOME/aw-press-public-<stamp>/, never under public_html;
# no temporary .php is written to the web root. The only theme file added is robots-tags.php (the site layer requires it).
set -eu

MODE=${1:-}
WP=${2:-}
REPO_THEME=${3:-}
die() { printf 'ERROR: %s\n' "$*" >&2; exit 1; }
[ -n "$MODE" ] && [ -n "$WP" ] || die "usage: press-public-deploy.sh apply|check|rollback <wp-root> [repo-theme-dir]"
[ -d "$WP/wp-content/themes/kits-by-wugweb" ] || die "not a WordPress root with kits-by-wugweb: $WP"
case "$WP" in *public_html*) ;; *) die "expected the web root (public_html) as <wp-root>: $WP" ;; esac
WPC="wp --path=$WP"
THEME="$WP/wp-content/themes/kits-by-wugweb"
STATE="$HOME/aw-press-public-applied"
SCF_ID=35502

home=$($WPC option get home 2>/dev/null || echo none)
case "$home" in https://staging.animalwrites.in*) ;; *) die "not staging (home=$home). Stop." ;; esac

count_in() { grep -cF -- "$2" "$1" 2>/dev/null || true; }
need_once() { n=$(count_in "$1" "$2"); [ "$n" = "1" ] || die "anchor found $n times (want 1) in $1: $2"; }
replace_once() {
  need_once "$1" "$2"
  awk -v o="$2" -v n="$3" '{ i=index($0,o); if (i) { $0 = substr($0,1,i-1) n substr($0,i+length(o)) } print }' "$1" > "$1.pp.tmp" && mv "$1.pp.tmp" "$1"
}
insert_after() {
  need_once "$1" "$2"
  awk -v a="$2" -v t="$3" '{ print } index($0,a) && !d { print t; d=1 }' "$1" > "$1.pp.tmp" && mv "$1.pp.tmp" "$1"
}
lint() { php -l "$1" >/dev/null 2>&1 || die "php -l failed: $1"; }
prefix() { $WPC eval 'global $wpdb; echo $wpdb->prefix;' 2>/dev/null | tail -1; }

case "$MODE" in
apply)
  [ ! -e "$STATE" ] || die "already applied (marker $STATE). Run rollback first."
  [ -f "$REPO_THEME/templates/single-aw_press.html" ] || die "repo template not found under $REPO_THEME"
  [ -f "$REPO_THEME/assets/site/robots-tags.php" ] || die "robots-tags.php not found under $REPO_THEME/assets/site"
  STAMP=$(date +%Y%m%d-%H%M%S)
  BK="$HOME/aw-press-public-$STAMP"
  case "$BK" in *public_html*) die "backup path is under the web root: $BK" ;; esac
  mkdir -p "$BK" && chmod 700 "$BK"
  : > "$BK/created.txt"

  # Backups (all outside the web root).
  $WPC post get "$SCF_ID" --field=post_content > "$BK/scf-post-$SCF_ID.serialized.txt" || die "backup of SCF post $SCF_ID failed"
  [ -s "$BK/scf-post-$SCF_ID.serialized.txt" ] || die "SCF post $SCF_ID is empty; refusing"
  for rel in templates/single-aw_press.html content/hubs.php site.php robots-tags.php; do
    f="$THEME/$rel"
    if [ -f "$f" ]; then
      mkdir -p "$BK/theme/$(dirname -- "$rel")"
      cp -p "$f" "$BK/theme/$rel"
    else
      echo "$rel" >> "$BK/created.txt"
    fi
  done
  printf '%s\n' "$BK" > "$BK/BACKUP_DIR"

  # Snapshot before.
  cat > "$BK/snapshot.php" <<'PHP'
<?php
$pt = get_post_type_object( 'aw_press' );
echo wp_json_encode( array( 'public' => $pt ? (bool) $pt->public : null, 'publicly_queryable' => $pt ? (bool) $pt->publicly_queryable : null, 'has_archive' => $pt ? $pt->has_archive : null, 'rewrite' => $pt ? $pt->rewrite : null, 'published' => (int) wp_count_posts( 'aw_press' )->publish ) ), "\n";
PHP
  $WPC eval-file "$BK/snapshot.php" > "$BK/snapshot-before.json" 2>/dev/null || die "snapshot before failed"

  # 1. SCF post type through SCF's API (Local JSON then saves the theme's acf-json file).
  cat > "$BK/set-press-public.php" <<'PHP'
<?php
$post = acf_get_internal_post_type( 35502, 'acf-post-type' );
if ( ! is_array( $post ) || 'aw_press' !== ( $post['post_type'] ?? '' ) ) {
	echo "STOP: post 35502 is not the aw_press definition\n";
	return;
}
$post['public']             = true;
$post['publicly_queryable'] = true;
$post['has_archive']        = false;
$post['rewrite']            = array( 'permalink_rewrite' => 'custom_permalink', 'slug' => 'press', 'with_front' => '0', 'feeds' => '0', 'pages' => '1' );
acf_update_internal_post_type( $post, 'acf-post-type' );
flush_rewrite_rules( false );
echo "ok: aw_press public, slug press\n";
PHP
  $WPC eval-file "$BK/set-press-public.php" || die "SCF change failed (backup in $BK)"

  # 2. Theme files.
  mkdir -p "$THEME/templates"
  cp -p "$REPO_THEME/templates/single-aw_press.html" "$THEME/templates/single-aw_press.html"
  cp -p "$REPO_THEME/assets/site/robots-tags.php" "$THEME/robots-tags.php"
  replace_once "$THEME/content/hubs.php" "( 'aw_press' === \$type ? 'false' : 'true' )" "'true'"
  insert_after "$THEME/site.php" "require_once __DIR__ . '/campaign/templates.php';" "require_once __DIR__ . '/robots-tags.php'; // Noindex for tag pagination and ?sort= (press-public change)."
  for f in "$THEME/content/hubs.php" "$THEME/site.php" "$THEME/robots-tags.php" "$THEME/templates/single-aw_press.html"; do
    case "$f" in *.php) lint "$f" ;; esac
  done

  # 3. Rank Math: include aw_press in the sitemap.
  $WPC option patch update rank-math-options-sitemap pt_aw_press_sitemap on >/dev/null || die "rank math option failed"

  # 4. Tag 301s (redirects only; no tag is deleted).
  cat > "$BK/redirects.php" <<'PHP'
<?php
global $wpdb; $t = $wpdb->prefix . 'rank_math_redirections'; $now = current_time( 'mysql' );
$map = array(
	'/tag/rule/'         => '/category/laws-rules/',
	'/tag/judgment/'     => '/category/courts-judgments/',
	'/tag/circular/'     => '/category/policy-government/',
	'/tag/notification/' => '/category/policy-government/',
	'/tag/job/'          => '/opportunities/',
	'/tag/internship/'   => '/opportunities/',
	'/tag/volunteer/'    => '/opportunities/',
	'/tag/fellowship/'   => '/opportunities/',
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
$dir = getenv( 'PRESS_BK' );
if ( $dir && $ids ) { file_put_contents( $dir . '/redirect-ids.txt', implode( "\n", $ids ) . "\n" ); }
PHP
  PRESS_BK="$BK" $WPC eval-file "$BK/redirects.php" || die "redirects failed"

  $WPC rewrite flush >/dev/null 2>&1 || true
  $WPC eval-file "$BK/snapshot.php" > "$BK/snapshot-after.json" 2>/dev/null || die "snapshot after failed"
  printf '%s\n' "$BK" > "$STATE"
  echo "APPLIED. Backup (outside the web root): $BK"
  echo "Next: sh press-public-deploy.sh check $WP"
  ;;

check)
  [ -f "$STATE" ] || die "not applied (no marker). Nothing to check."
  BK=$(cat "$STATE")
  echo "== aw_press before:"; cat "$BK/snapshot-before.json"
  echo "== aw_press after:";  cat "$BK/snapshot-after.json"
  echo "== press permalink"
  $WPC eval '$p = get_posts( array( "post_type" => "aw_press", "post_status" => "publish", "numberposts" => 1 ) ); if ( $p ) { $u = get_permalink( $p[0] ); echo $u, " -> id ", url_to_postid( $u ), "\n"; } else { echo "no published press item\n"; }'
  echo "== Rank Math sitemap option"
  $WPC option get rank-math-options-sitemap --format=json | tr ',' '\n' | grep pt_aw_press || echo "pt_aw_press_sitemap not set"
  PFX=$(prefix)
  echo "== tag redirects"
  $WPC db query "SELECT id, status, header_code, url_to FROM ${PFX}rank_math_redirections WHERE url_to LIKE '%category/laws-rules%' OR url_to LIKE '%/opportunities/%' OR url_to LIKE '%policy-government%' OR url_to LIKE '%courts-judgments%'" 2>/dev/null || echo "query failed"
  echo "== HTTP (staging is login-gated: set AW_COOKIE to a signed-in cookie file)"
  if [ -n "${AW_COOKIE:-}" ]; then
    for u in https://staging.animalwrites.in/press/ https://staging.animalwrites.in/tag/rule/ "https://staging.animalwrites.in/tag/rule/?sort=az"; do
      printf '%s -> ' "$u"; curl -s -o /dev/null -w '%{http_code} %{redirect_url}\n' -b "$AW_COOKIE" "$u"
    done
  else
    echo "skipped: no AW_COOKIE. Check in a browser while signed in."
  fi
  ;;

rollback)
  [ -f "$STATE" ] || die "not applied (no marker). Nothing to roll back."
  BK=$(cat "$STATE")
  $WPC post update "$SCF_ID" "$BK/scf-post-$SCF_ID.serialized.txt" >/dev/null || die "could not restore the SCF post (backup $BK)"
  for rel in templates/single-aw_press.html content/hubs.php site.php robots-tags.php; do
    if [ -f "$BK/theme/$rel" ]; then
      cp -p "$BK/theme/$rel" "$THEME/$rel"
      echo "restored $rel"
    fi
  done
  while read -r rel; do
    [ -n "$rel" ] || continue
    rm -f "${THEME:?}/${rel:?}"
    echo "removed $rel (added by this change)"
  done < "$BK/created.txt"
  if [ -f "$BK/redirect-ids.txt" ]; then
    PFX=$(prefix)
    for i in $(cat "$BK/redirect-ids.txt"); do $WPC db query "DELETE FROM ${PFX}rank_math_redirections WHERE id=$i" >/dev/null; done
    echo "removed redirects: $(tr '\n' ' ' < "$BK/redirect-ids.txt")"
  fi
  $WPC option patch update rank-math-options-sitemap pt_aw_press_sitemap off >/dev/null 2>&1 || true
  $WPC rewrite flush >/dev/null 2>&1 || true
  rm -f "${STATE:?}"
  echo "ROLLED BACK from $BK"
  ;;

*) die "unknown mode: $MODE (apply|check|rollback)" ;;
esac
