#!/bin/sh
# press-template-fix.sh: replace staging's single-aw_press.html with the repo version (press item page: outlet, date and
# format, Read-the-coverage button bound to the external URL, campaign link). STAGING ONLY. Nothing else changes.
#
# Usage:
#   sh press-template-fix.sh apply    <wp-root> <repo-theme-dir>   (repo-theme-dir = themes/kits-by-wugweb of a checkout)
#   sh press-template-fix.sh check    <wp-root>
#   sh press-template-fix.sh rollback <wp-root>
#
# Safety: refuses unless the site is staging; refuses a second apply (marker in $HOME); refuses if the database holds a
# site-editor copy of the template (that copy would override the file); backup goes to $HOME/aw-press-template-<stamp>/,
# never under public_html; no temporary .php is written to the web root.
set -eu

MODE=${1:-}
WP=${2:-}
REPO_THEME=${3:-}
die() { printf 'ERROR: %s\n' "$*" >&2; exit 1; }
[ -n "$MODE" ] && [ -n "$WP" ] || die "usage: press-template-fix.sh apply|check|rollback <wp-root> [repo-theme-dir]"
[ -d "$WP/wp-content/themes/kits-by-wugweb" ] || die "not a WordPress root with kits-by-wugweb: $WP"
case "$WP" in *public_html*) ;; *) die "expected the web root (public_html) as <wp-root>: $WP" ;; esac
WPC="wp --path=$WP"
TPL="$WP/wp-content/themes/kits-by-wugweb/templates/single-aw_press.html"
STATE="$HOME/aw-press-template-applied"

home=$($WPC option get home 2>/dev/null || echo none)
case "$home" in https://staging.animalwrites.in*) ;; *) die "not staging (home=$home). Stop." ;; esac

PFX=$($WPC eval 'global $wpdb; echo $wpdb->prefix;' 2>/dev/null | tail -1)

case "$MODE" in
apply)
  [ ! -e "$STATE" ] || die "already applied (marker $STATE). Run rollback first."
  [ -f "$REPO_THEME/templates/single-aw_press.html" ] || die "repo template not found under $REPO_THEME/templates"
  [ -f "$TPL" ] || die "staging template not found: $TPL"
  # A site-editor copy in the database overrides the file; stop rather than change a file nobody will see.
  n=$($WPC db query "SELECT COUNT(*) FROM ${PFX}posts WHERE post_type='wp_template' AND post_name LIKE '%single-aw_press%'" 2>/dev/null | tail -1)
  [ "${n:-0}" = "0" ] || die "a database copy of single-aw_press exists ($n); the file would be overridden. Stop."
  STAMP=$(date +%Y%m%d-%H%M%S)
  BK="$HOME/aw-press-template-$STAMP"
  case "$BK" in *public_html*) die "backup path is under the web root: $BK" ;; esac
  mkdir -p "$BK" && chmod 700 "$BK"
  cp -p "$TPL" "$BK/single-aw_press.html.before"
  printf '%s\n' "$BK" > "$BK/BACKUP_DIR"
  cp "$REPO_THEME/templates/single-aw_press.html" "$TPL.new"
  mv "$TPL.new" "$TPL"
  # The new file must have no stray closing text and balanced groups before it is kept.
  if grep -q '^/div>' "$TPL" || grep -q '^[^<]*/div>' "$TPL"; then
    cp -p "$BK/single-aw_press.html.before" "$TPL"
    die "stray /div> text in the new template; restored the old file"
  fi
  opens=$(grep -o '<!-- wp:group' "$TPL" | wc -l | tr -d ' ')
  closes=$(grep -o '<!-- /wp:group -->' "$TPL" | wc -l | tr -d ' ')
  [ "$opens" = "$closes" ] || { cp -p "$BK/single-aw_press.html.before" "$TPL"; die "group blocks unbalanced ($opens/$closes); restored"; }
  $WPC cache flush >/dev/null 2>&1 || true
  printf '%s\n' "$BK" > "$STATE"
  echo "APPLIED. Backup (outside the web root): $BK"
  echo "Next: sh press-template-fix.sh check $WP"
  ;;

check)
  [ -f "$STATE" ] || die "not applied (no marker). Nothing to check."
  echo "== template on disk"
  grep -c 'kits/post-field' "$TPL" | sed 's/^/post-field bindings: /'
  grep -c 'press_read_label' "$TPL" | sed 's/^/Read button binding: /'
  grep -c "^/div>" "$TPL" | sed 's/^/stray /div> lines (want 0): /'
  echo "== press keys in the binding list"
  $WPC eval 'echo implode( ", ", array_keys( apply_filters( "kits_post_fields", array() ) ) ), "\n";' 2>/dev/null | tr ',' '\n' | grep press_ || echo "press keys not in the binding registry"
  echo "== HTTP (staging is login-gated: set AW_COOKIE to a signed-in cookie file)"
  if [ -n "${AW_COOKIE:-}" ]; then
    curl -s -b "$AW_COOKIE" https://staging.animalwrites.in/press/ | grep -c 'Read the coverage' | sed 's/^/Read-the-coverage on /press\/ (want >0 when an item is open): /'
  else
    echo "skipped: no AW_COOKIE. Open one press item while signed in and check the outlet, date, format, button and campaign link."
  fi
  ;;

rollback)
  [ -f "$STATE" ] || die "not applied (no marker). Nothing to roll back."
  BK=$(cat "$STATE")
  cp -p "$BK/single-aw_press.html.before" "$TPL"
  $WPC cache flush >/dev/null 2>&1 || true
  rm -f "${STATE:?}"
  echo "ROLLED BACK the template from $BK"
  ;;

*) die "unknown mode: $MODE (apply|check|rollback)" ;;
esac
