#!/usr/bin/env bash
# Arg 1: backup dir under $HOME from --apply. Restores the three files, removes includes/native-blocks.php, sets both wp_blocks to draft.
set -uo pipefail
B="$HOME/$1"; T="wp-content/themes/kits-by-wugweb"
cd "$HOME/domains/staging.animalwrites.in/public_html" || exit 1
W=(wp --skip-plugins=mailweb,updraftplus)
[ -f "$B/site.php.bak" ] && [ -f "$B/home.php.bak" ] && [ -f "$B/campaign-tools.php.bak" ] || { echo "   no backup in $1"; exit 1; }
cp -p "$B/site.php.bak" "$T/site.php" && cp -p "$B/home.php.bak" "$T/includes/home.php" && cp -p "$B/campaign-tools.php.bak" "$T/includes/campaign-tools.php" && echo "   restored site.php, home.php, campaign-tools.php"
[ -f "$B/native-blocks.created" ] && rm -f "$T/includes/native-blocks.php" && echo "   removed includes/native-blocks.php"
for s in aw-home-content aw-side-default-card; do
  id=$("${W[@]}" post list --post_type=wp_block --name="$s" --post_status=any --format=ids 2>/dev/null | head -n 1)
  [ -n "$id" ] && "${W[@]}" post update "$id" --post_status=draft >/dev/null 2>&1 && echo "   $s set to draft (not deleted)"
done
