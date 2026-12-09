#!/bin/sh
# bindings-site-layer.sh: put the site-layer binding sources back on STAGING (Kits Core's registry is gone there), with the
# press keys. STAGING ONLY. Changes one file: content/bindings.php (anchored patch, see bindings-site-layer.php).
#
# Usage:
#   sh bindings-site-layer.sh apply    <wp-root> <repo-theme-dir>   (repo-theme-dir = themes/kits-by-wugweb of a checkout)
#   sh bindings-site-layer.sh check    <wp-root>
#   sh bindings-site-layer.sh rollback <wp-root>
#
# The post-check is a RENDER check, not a filter check: it renders a real press item's Read button through do_blocks, and,
# when AW_COOKIE is set, fetches PRESS_URL (must show "Read the coverage") and OPP_URL (must show an Apply link).
# Any failed check restores the backup. Backups go to $HOME/aw-bindings-site-layer-<stamp>/, outside public_html.
set -eu

MODE=${1:-}
WP=${2:-}
REPO_THEME=${3:-}
die() { printf 'ERROR: %s\n' "$*" >&2; exit 1; }
[ -n "$MODE" ] && [ -n "$WP" ] || die "usage: bindings-site-layer.sh apply|check|rollback <wp-root> [repo-theme-dir]"
case "$WP" in *public_html*) ;; *) die "expected the web root (public_html) as <wp-root>: $WP" ;; esac
WPC="wp --path=$WP"
THEME="$WP/wp-content/themes/kits-by-wugweb"
BIND="$THEME/content/bindings.php"
STATE="$HOME/aw-bindings-site-layer-applied"
SCRIPT_DIR=$(CDPATH= cd -- "$(dirname -- "$0")" && pwd)

home=$($WPC option get home 2>/dev/null || echo none)
case "$home" in https://staging.animalwrites.in*) ;; *) die "not staging (home=$home). Stop." ;; esac

# Render check: a real press item, through do_blocks, plus whether the source is registered.
render_check() {  # $1 = folder for the eval file (outside the web root)
  cat > "$1/render-check.php" <<'PHP'
<?php
$p = get_posts( array( 'post_type' => 'aw_press', 'post_status' => 'publish', 'numberposts' => 1 ) );
if ( ! $p ) { echo "RENDER:no-press-item\n"; return; }
global $post;
$post = $p[0];
setup_postdata( $post );
$reg  = function_exists( 'get_all_registered_block_bindings_sources' ) ? get_all_registered_block_bindings_sources() : array();
echo 'REGISTERED:' . ( isset( $reg['kits/post-field'] ) ? 'yes' : 'no' ) . "\n";
$html = do_blocks( '<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"kits/post-field","args":{"key":"press_read_label"}}}}} --><p></p><!-- /wp:paragraph -->' );
echo 'RENDER:' . ( false !== strpos( $html, 'Read the coverage' ) ? 'ok' : 'missing' ) . "\n";
PHP
  $WPC eval-file "$1/render-check.php" 2>&1
}

case "$MODE" in
apply)
  [ ! -e "$STATE" ] || die "already applied (marker $STATE). Run rollback first."
  [ -f "$BIND" ] || die "staging bindings not found: $BIND"
  [ -f "$SCRIPT_DIR/bindings-site-layer.php" ] || die "helper missing: $SCRIPT_DIR/bindings-site-layer.php"
  STAMP=$(date +%Y%m%d-%H%M%S)
  BK="$HOME/aw-bindings-site-layer-$STAMP"
  case "$BK" in *public_html*) die "backup path is under the web root: $BK" ;; esac
  mkdir -p "$BK" && chmod 700 "$BK"
  cp -p "$BIND" "$BK/bindings.php.before"
  printf '%s\n' "$BK" > "$BK/BACKUP_DIR"
  cp "$SCRIPT_DIR/bindings-site-layer.php" "$BK/patch.php"
  php "$BK/patch.php" "$BIND" "$BK/bindings.patched.php" || die "anchors did not match the live file; nothing changed"
  php -l "$BK/bindings.patched.php" >/dev/null 2>&1 || die "patched file fails php -l; nothing changed"
  cp "$BK/bindings.patched.php" "$BIND.new" && mv "$BIND.new" "$BIND"
  $WPC cache flush >/dev/null 2>&1 || true
  out=$(render_check "$BK" || true)
  echo "$out"
  if ! echo "$out" | grep -q 'REGISTERED:yes' || ! echo "$out" | grep -q 'RENDER:ok'; then
    cp -p "$BK/bindings.php.before" "$BIND"; $WPC cache flush >/dev/null 2>&1 || true
    die "render check failed; restored the backup ($BK)"
  fi
  if [ -n "${AW_COOKIE:-}" ] && [ -n "${PRESS_URL:-}" ]; then
    curl -s -b "$AW_COOKIE" "$PRESS_URL" | grep -q 'Read the coverage' || { cp -p "$BK/bindings.php.before" "$BIND"; die "PRESS_URL does not show 'Read the coverage'; restored"; }
    echo "PRESS_URL: ok"
  fi
  if [ -n "${AW_COOKIE:-}" ] && [ -n "${OPP_URL:-}" ]; then
    curl -s -b "$AW_COOKIE" "$OPP_URL" | grep -qi 'apply' || { cp -p "$BK/bindings.php.before" "$BIND"; die "OPP_URL shows no Apply link; restored"; }
    echo "OPP_URL: ok"
  fi
  printf '%s\n' "$BK" > "$STATE"
  echo "APPLIED. Backup (outside the web root): $BK"
  ;;

check)
  [ -f "$STATE" ] || die "not applied (no marker). Nothing to check."
  BK=$(cat "$STATE")
  render_check "$BK"
  ;;

rollback)
  [ -f "$STATE" ] || die "not applied (no marker). Nothing to roll back."
  BK=$(cat "$STATE")
  cp -p "$BK/bindings.php.before" "$BIND"
  $WPC cache flush >/dev/null 2>&1 || true
  rm -f "${STATE:?}"
  echo "ROLLED BACK content/bindings.php from $BK"
  ;;

*) die "unknown mode: $MODE (apply|check|rollback)" ;;
esac
