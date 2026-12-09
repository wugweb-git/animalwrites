#!/usr/bin/env bash
# Batch 1: make hard-coded copy editable on STAGING. Dry-run by default.
#   bash apply.sh                 # dry run: prints what would change, changes nothing
#   bash apply.sh --apply         # back up, then apply on staging
#   bash apply.sh --rollback DIR  # restore from a backup folder made by --apply
#
# Needs SSH_TARGET (user@host) and SSH_PORT, and an ssh key via SSH_KEY. Nothing is hard-coded here.
# Remote paths are under the staging site root; backups go to ~/aw-backups (outside the web root).
set -euo pipefail

MODE="dry"; ROLLBACK_DIR=""
case "${1:-}" in
  --apply) MODE="apply" ;;
  --rollback) MODE="rollback"; ROLLBACK_DIR="${2:?backup dir required}" ;;
  "" ) ;;
  *) echo "usage: $0 [--apply | --rollback <backup-dir>]" >&2; exit 2 ;;
esac

: "${SSH_TARGET:?set SSH_TARGET=user@host}"
: "${SSH_PORT:?set SSH_PORT}"
: "${SSH_KEY:?set SSH_KEY=path to key}"
SSH=(ssh -o LogLevel=ERROR -i "$SSH_KEY" -p "$SSH_PORT" "$SSH_TARGET")
SITE='$HOME/domains/staging.animalwrites.in/public_html'
THEME="$SITE/wp-content/themes/kits-by-wugweb"
MU="$SITE/wp-content/mu-plugins"
TS="$(date +%Y%m%d-%H%M%S)"
BK="\$HOME/aw-backups/batch1-$TS"

# The one code change: a must-use file that replaces the typed year with the current year.
# A mu-plugin needs no edit to the theme; deleting the file rolls it back.
YEAR_FILE="aw-footer-year.php"
read -r -d '' YEAR_PHP <<'PHP' || true
<?php
/**
 * Footer copyright year: replaces the typed year in the footer with the current one.
 * Staging batch 1. Remove this file to roll back.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
add_filter(
	'render_block',
	static function ( $html ) {
		if ( false === strpos( $html, '© 2026 Animal Writes' ) ) {
			return $html;
		}
		return str_replace( '© 2026 Animal Writes', '© ' . wp_date( 'Y' ) . ' Animal Writes', $html );
	}
);
PHP

echo "== mode: $MODE  target: $SSH_TARGET  site: staging"
echo "== 1. footer template part: confirm no wp_template_part override"
"${SSH[@]}" "bash -s" <<'REMOTE'
cd "$HOME/domains/staging.animalwrites.in/public_html" || exit 1
wp --skip-plugins=mailweb,updraftplus --skip-themes db query "SELECT ID, post_name FROM wp_posts WHERE post_type='wp_template_part' AND post_name='footer'" 2>/dev/null | tail -n +2 | sed 's/^/   DB template-part rows named footer: /' ; echo "   (no line above = none)"
REMOTE

echo "== 2. copyright year: mu-plugin $MU/$YEAR_FILE"
if [ "$MODE" = "dry" ]; then
  echo "   would write $YEAR_FILE (${#YEAR_PHP} chars), backup first to $BK"
  echo "   text it would write:"; printf '%s\n' "$YEAR_PHP" | sed 's/^/     /'
elif [ "$MODE" = "apply" ]; then
  "${SSH[@]}" "mkdir -p $BK && cp -p \"$THEME/parts/footer.html\" \"$THEME/patterns/footer-blocks.php\" $BK/ 2>/dev/null; echo \"   backup: $BK\""
  printf '%s\n' "$YEAR_PHP" | "${SSH[@]}" "cat > \"$MU/$YEAR_FILE\" && echo \"   wrote $MU/$YEAR_FILE\""
  echo "   backup folder (keep for rollback): $BK (remote)"
fi

echo "== 3. banners: no change in this kit (see README: the named files do not exist on staging)"
echo "== 4. help-now / wp_block 12750: no change in this kit (see README: decision needed)"

if [ "$MODE" = "rollback" ]; then
  echo "== rollback from $ROLLBACK_DIR"
  "${SSH[@]}" "rm -f \"$MU/$YEAR_FILE\" && echo '   removed $YEAR_FILE'"
  echo "   restore theme files from $ROLLBACK_DIR only if they were changed (none are in batch 1)"
fi
echo "== done ($MODE)"
