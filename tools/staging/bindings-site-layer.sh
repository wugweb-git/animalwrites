#!/bin/sh
# bindings-site-layer.sh: put the site-layer binding sources back on STAGING (Kits Core's registry is gone there), with the
# press keys. STAGING ONLY. Changes two files: content/bindings.php (anchored patch) and site.php (one list entry), both
# through bindings-site-layer.php. Why site.php: its else-branch (no Kits Core) leaves 'bindings' out of its load list.
#
# Usage:
#   sh bindings-site-layer.sh apply    <wp-root>   (wp-root = the web root, e.g. .../public_html)
#   sh bindings-site-layer.sh check    <wp-root>
#   sh bindings-site-layer.sh rollback <wp-root>
#
# The post-check is a RENDER check through the template loader (as WP-CLI sees the site), not a filter check:
#   PRESS_URL must contain "Read the coverage"; OPP_URL must contain an Apply link.
# Any failed check restores both backups. Backups go to $HOME/aw-bindings-site-layer-<stamp>/, outside public_html.
set -eu

MODE=${1:-}
WP=${2:-}
die() { printf 'ERROR: %s\n' "$*" >&2; exit 1; }
[ -n "$MODE" ] && [ -n "$WP" ] || die "usage: bindings-site-layer.sh apply|check|rollback <wp-root>"
case "$WP" in *public_html*) ;; *) die "expected the web root (public_html) as <wp-root>: $WP" ;; esac
WPBIN=$(command -v wp) || die "wp not found"
THEME="$WP/wp-content/themes/kits-by-wugweb"
BIND="$THEME/content/bindings.php"
SITE="$THEME/site.php"
STATE="$HOME/aw-bindings-site-layer-applied"
PRESS_URL=${PRESS_URL:-https://staging.animalwrites.in/press/indias-animal-testing-rules-are-we-making-cruelty-legal/}
OPP_URL=${OPP_URL:-https://staging.animalwrites.in/opportunities/data-management-associate-photo-video-content/}
SCRIPT_DIR=$(CDPATH= cd -- "$(dirname -- "$0")" && pwd)

home=$(cd "$WP" && php "$WPBIN" --user=1 option get home 2>/dev/null || echo none)
case "$home" in https://staging.animalwrites.in*) ;; *) die "not staging (home=$home). Stop." ;; esac

# Render one URL through the template loader and print PRESS:ok|missing or OPP:ok|missing.
# $1 = URL, $2 = PRESS or OPP. Runs from the WP root so wp-cli finds the install.
render_url() {
  url=$1; kind=$2
  if [ "$kind" = PRESS ]; then
    test_expr='echo strpos($o,"Read the coverage")!==false ? "PRESS:ok\n" : "PRESS:missing\n";'
  else
    test_expr='echo preg_match("#Apply[^<]{0,40}</a>#i",$o) ? "OPP:ok\n" : "OPP:missing\n";'
  fi
  ( cd "$WP" && php "$WPBIN" --user=1 --url="$url" eval "define(\"WP_USE_THEMES\",true); wp(); ob_start(); require ABSPATH.WPINC.\"/template-loader.php\"; \$o=ob_get_clean(); $test_expr" 2>&1 )
}

restore_both() {  # $1 = backup folder
  cp -p "$1/bindings.php.before" "$BIND"
  cp -p "$1/site.php.before" "$SITE"
  ( cd "$WP" && php "$WPBIN" --user=1 cache flush >/dev/null 2>&1 ) || true
}

case "$MODE" in
apply)
  [ ! -e "$STATE" ] || die "already applied (marker $STATE). Run rollback first."
  [ -f "$BIND" ] || die "staging bindings not found: $BIND"
  [ -f "$SITE" ] || die "staging site.php not found: $SITE"
  [ -f "$SCRIPT_DIR/bindings-site-layer.php" ] || die "helper missing: $SCRIPT_DIR/bindings-site-layer.php"
  STAMP=$(date +%Y%m%d-%H%M%S)
  BK="$HOME/aw-bindings-site-layer-$STAMP"
  case "$BK" in *public_html*) die "backup path is under the web root: $BK" ;; esac
  mkdir -p "$BK" && chmod 700 "$BK"
  cp -p "$BIND" "$BK/bindings.php.before"
  cp -p "$SITE" "$BK/site.php.before"
  cp "$SCRIPT_DIR/bindings-site-layer.php" "$BK/patch.php"
  php "$BK/patch.php" "$BIND" "$BK/bindings.patched.php" "$SITE" "$BK/site.patched.php" || die "anchors did not match; nothing changed"
  php -l "$BK/bindings.patched.php" >/dev/null 2>&1 || die "patched bindings.php fails php -l; nothing changed"
  php -l "$BK/site.patched.php" >/dev/null 2>&1 || die "patched site.php fails php -l; nothing changed"
  cp "$BK/bindings.patched.php" "$BIND.new" && mv "$BIND.new" "$BIND"
  cp "$BK/site.patched.php" "$SITE.new" && mv "$SITE.new" "$SITE"
  ( cd "$WP" && php "$WPBIN" --user=1 cache flush >/dev/null 2>&1 ) || true
  press=$(render_url "$PRESS_URL" PRESS || true)
  opp=$(render_url "$OPP_URL" OPP || true)
  echo "$press"
  echo "$opp"
  if ! echo "$press" | grep -q 'PRESS:ok' || ! echo "$opp" | grep -q 'OPP:ok'; then
    restore_both "$BK"
    die "render check failed; both files restored from $BK"
  fi
  printf '%s\n' "$BK" > "$STATE"
  echo "APPLIED. Backup (outside the web root): $BK"
  ;;

check)
  [ -f "$STATE" ] || die "not applied (no marker). Nothing to check."
  echo "$(render_url "$PRESS_URL" PRESS || true)"
  echo "$(render_url "$OPP_URL" OPP || true)"
  ;;

rollback)
  [ -f "$STATE" ] || die "not applied (no marker). Nothing to roll back."
  BK=$(cat "$STATE")
  restore_both "$BK"
  rm -f "${STATE:?}"
  echo "ROLLED BACK content/bindings.php and site.php from $BK"
  ;;

*) die "unknown mode: $MODE (apply|check|rollback)" ;;
esac
