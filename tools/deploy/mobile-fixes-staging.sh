#!/bin/sh
# mobile-fixes-staging.sh: apply, check or roll back the CSS-only and head-meta
# mobile fixes on the STAGING theme (kits-by-wugweb 2.2.2). POSIX sh, no perl.
#
# Staging's theme is FLATTENED: the site layer sits at the theme root
# ($THEME/site.css, $THEME/site.php, $THEME/includes/). The source files stay in
# the repo's assets/site/ layout.
#
# Usage:
#   sh mobile-fixes-staging.sh check    <SRC_ASSETS_SITE> [THEME_DIR]
#   sh mobile-fixes-staging.sh apply    <SRC_ASSETS_SITE> [THEME_DIR]
#   sh mobile-fixes-staging.sh rollback <THEME_DIR> <STAMP>
#
# SRC_ASSETS_SITE  the checkout's themes/kits-by-wugweb/assets/site directory
#                  (site.css, site.php, includes/mobile-shell.php).
# THEME_DIR        staging theme root. Default:
#                  $HOME/domains/staging.animalwrites.in/public_html/wp-content/themes/kits-by-wugweb
# STAMP            backup stamp printed by apply (e.g. 20261209-120000).
#
# Backups are written to $HOME/aw-mobile-fixes-<STAMP>/, OUTSIDE the web root,
# so no PHP source is downloadable from the theme directory. Temporary files are
# written there too, never inside the theme.
#
# Env: WP_PATH (WordPress root for wp-cli purge; default: the staging public_html),
#      WP_BIN (default: wp), SKIP_PURGE=1 to skip the cache purge.
#
# Anchors checked before apply (apply refuses otherwise):
#   - site.css md5 = 876f6f923e2dac6b6eaa44867b04ea4a and no end marker yet
#   - site.php has the law-tiles anchor exactly once and no mobile-shell line
#   - includes/mobile-shell.php is absent
# The require line is inserted directly after the law-tiles anchor line; any line
# that follows the anchor (for example the campaign/templates.php require) is kept.
# Rollback restores site.css and site.php from the backup directory, removes
# includes/mobile-shell.php, and purges the cache.

set -eu

MODE=${1:-}
SRC=${2:-}
THEME=${3:-$HOME/domains/staging.animalwrites.in/public_html/wp-content/themes/kits-by-wugweb}
WP_PATH=${WP_PATH:-$HOME/domains/staging.animalwrites.in/public_html}
WP_BIN=${WP_BIN:-wp}

SITE_CSS_MD5=876f6f923e2dac6b6eaa44867b04ea4a
ANCHOR='require_once __DIR__ . '\''/includes/law-tiles.php'\'';'
SHELL_LINE='require_once __DIR__ . '\''/includes/mobile-shell.php'\''; // viewport-fit=cover, theme-color, lang="hi" on Devanagari; no Kits Core calls'
BLOCK_START='=== AW mobile app shell and accessibility fixes'
BLOCK_END='=== end AW mobile fixes ==='

die() { echo "ERROR: $*" >&2; exit 1; }

md5_of() {
  if command -v md5sum >/dev/null 2>&1; then md5sum "$1" | cut -d' ' -f1
  else md5 -q "$1"; fi
}

purge() {
  if [ "${SKIP_PURGE:-0}" = 1 ]; then echo "purge skipped (SKIP_PURGE=1)"; return 0; fi
  if command -v "$WP_BIN" >/dev/null 2>&1 || [ -x "$WP_BIN" ]; then
    "$WP_BIN" --path="$WP_PATH" litespeed-purge all 2>/dev/null \
      && echo "purged LiteSpeed cache" \
      || echo "WARN: litespeed-purge unavailable; purge the cache from the host panel"
    # kits-cache parts key on mtime+size, so they regenerate on the next request.
  else
    echo "WARN: wp-cli not found ($WP_BIN); purge the cache manually"
  fi
}

[ -n "$MODE" ] || die "usage: $0 check|apply <SRC_ASSETS_SITE> [THEME_DIR] | rollback <THEME_DIR> <STAMP>"

# Refuse a backup location inside the theme (web-root exposure).
bk_dir_for() {
  bk="$HOME/aw-mobile-fixes-$1"
  case "$bk" in
    "$THEME"|"$THEME"/*) die "backup directory $bk is inside the theme; refusing" ;;
  esac
  echo "$bk"
}

case "$MODE" in
check|apply)
  [ -n "$SRC" ] || die "SRC_ASSETS_SITE required"
  [ -f "$SRC/site.css" ] && [ -f "$SRC/site.php" ] && [ -f "$SRC/includes/mobile-shell.php" ] \
    || die "source files missing under $SRC"
  SITE_CSS="$THEME/site.css"
  SITE_PHP="$THEME/site.php"
  SHELL_PHP="$THEME/includes/mobile-shell.php"
  [ -f "$SITE_CSS" ] && [ -f "$SITE_PHP" ] || die "staging files not found under $THEME (expected $THEME/site.css and $THEME/site.php)"

  # --- anchor checks ---
  [ "$(md5_of "$SITE_CSS")" = "$SITE_CSS_MD5" ] \
    || die "site.css md5 differs from $SITE_CSS_MD5 (live file changed or already patched)"
  if grep -qF "$BLOCK_END" "$SITE_CSS"; then die "site.css already has the end marker"; fi
  n=$(grep -cF "$ANCHOR" "$SITE_PHP" || true)
  [ "$n" = 1 ] || die "site.php law-tiles anchor found $n times (need exactly 1)"
  if grep -qF 'mobile-shell.php' "$SITE_PHP"; then die "site.php already requires mobile-shell.php"; fi
  [ ! -e "$SHELL_PHP" ] || die "includes/mobile-shell.php already exists"
  # the source block must be present and well-formed
  grep -qF "$BLOCK_START" "$SRC/site.css" || die "source site.css has no mobile block"
  grep -qF "$BLOCK_END" "$SRC/site.css" || die "source site.css has no end marker"
  php -l "$SRC/includes/mobile-shell.php" >/dev/null 2>&1 || die "source mobile-shell.php fails php -l"

  if [ "$MODE" = check ]; then
    echo "check OK: anchors match; apply would patch $THEME (backups in $HOME/aw-mobile-fixes-<stamp>/)"
    exit 0
  fi

  STAMP=$(date +%Y%m%d-%H%M%S)
  BK=$(bk_dir_for "$STAMP")
  mkdir -p "$BK" || die "cannot create $BK"
  cp -p "$SITE_CSS" "$BK/site.css"
  cp -p "$SITE_PHP" "$BK/site.php"

  # 1. append the CSS block (only the marked block, from the source checkout)
  sed -n "/$BLOCK_START/,/$BLOCK_END/p" "$SRC/site.css" > "$BK/mobile-block.tmp"
  { printf '\n'; cat "$BK/mobile-block.tmp"; } >> "$SITE_CSS"

  # 2. copy the PHP shell file (includes/ may not exist on a flattened theme)
  mkdir -p "$THEME/includes"
  cp "$SRC/includes/mobile-shell.php" "$SHELL_PHP"

  # 3. insert the require line directly after the anchor line
  awk -v anchor="$ANCHOR" -v line="$SHELL_LINE" '
    { print }
    index($0, anchor) && !done { print line; done = 1 }
  ' "$SITE_PHP" > "$BK/site.php.new" && mv "$BK/site.php.new" "$SITE_PHP"

  # 4. lint
  if ! php -l "$SITE_PHP" >/dev/null 2>&1 || ! php -l "$SHELL_PHP" >/dev/null 2>&1; then
    echo "php -l failed: rolling back" >&2
    sh "$0" rollback "$THEME" "$STAMP"
    die "apply aborted and rolled back"
  fi

  purge
  echo "applied. backup stamp: $STAMP (backups in $BK)"
  echo "rollback: sh $0 rollback $THEME $STAMP"
  ;;

rollback)
  THEME=${2:-}
  STAMP=${3:-}
  [ -n "$THEME" ] && [ -n "$STAMP" ] || die "usage: $0 rollback <THEME_DIR> <STAMP>"
  BK=$(bk_dir_for "$STAMP")
  SITE_CSS="$THEME/site.css"
  SITE_PHP="$THEME/site.php"
  SHELL_PHP="$THEME/includes/mobile-shell.php"
  [ -f "$BK/site.css" ] || die "no backup $BK/site.css"
  [ -f "$BK/site.php" ] || die "no backup $BK/site.php"
  cp -p "$BK/site.css" "$SITE_CSS"
  cp -p "$BK/site.php" "$SITE_PHP"
  rm -f "$SHELL_PHP"
  [ "$(md5_of "$SITE_CSS")" = "$SITE_CSS_MD5" ] || echo "WARN: restored site.css md5 differs from the original"
  purge
  echo "rolled back from $BK"
  ;;

*) die "unknown mode: $MODE" ;;
esac
