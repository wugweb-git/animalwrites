#!/usr/bin/env bash
# Applies batch 4 item 2 on staging. Arg 1: scratch dir under $HOME (uploaded payload). Creates the two wp_blocks
# (refuses if either slug exists), backs up the two PHP files, swaps them, runs the render check, restores on failure.
set -uo pipefail
B="$HOME/$1"; T="wp-content/themes/kits-by-wugweb"
cd "$HOME/domains/staging.animalwrites.in/public_html" || exit 1
W=(wp --skip-plugins=mailweb,updraftplus)
block_id() { "${W[@]}" post list --post_type=wp_block --name="$1" --post_status=any --format=ids 2>/dev/null | head -n 1; }
restore() {
  [ -f "$B/home.php.bak" ] && cp -p "$B/home.php.bak" "$T/includes/home.php" && echo "   restored home.php"
  [ -f "$B/campaign-tools.php.bak" ] && cp -p "$B/campaign-tools.php.bak" "$T/includes/campaign-tools.php" && echo "   restored campaign-tools.php"
  for s in aw-home-content aw-side-default-card; do
    id=$(block_id "$s"); [ -n "$id" ] && "${W[@]}" post update "$id" --post_status=draft >/dev/null 2>&1 && echo "   $s set to draft"
  done
}
h_want=$(sed -n 1p "$B/expected-before.sha256" | awk '{print $1}'); c_want=$(sed -n 2p "$B/expected-before.sha256" | awk '{print $1}')
[ "$(sha256sum "$T/includes/home.php" | awk '{print $1}')" = "$h_want" ] || { echo "   ABORT: home.php changed since review"; exit 1; }
[ "$(sha256sum "$T/includes/campaign-tools.php" | awk '{print $1}')" = "$c_want" ] || { echo "   ABORT: campaign-tools.php changed since review"; exit 1; }
[ "$(grep -rl 'function aw_block_template' "$T" | wc -l | tr -d ' ')" = "0" ] || { echo "   ABORT: aw_block_template already defined"; exit 1; }
for f in home.php.new campaign-tools.php.new; do php -l "$B/$f" >/dev/null || { echo "   ABORT: php -l failed on $f"; exit 1; }; done
echo "   reviewed files match; php -l ok"
for s in aw-home-content aw-side-default-card; do
  [ -z "$(block_id "$s")" ] || { echo "   ABORT: wp_block $s already exists"; exit 1; }
done
mk() {
  id=$("${W[@]}" post create --post_type=wp_block --post_name="$1" --post_title="$2" --post_status=publish --post_content="$(cat "$B/$3")" --porcelain 2>/dev/null)
  if [ -z "$id" ]; then echo "   ABORT: could not create $1"; restore; exit 1; fi
  got=$("${W[@]}" post get "$id" --field=post_name 2>/dev/null)
  if [ "$got" != "$1" ]; then echo "   ABORT: slug came back as '$got' for $1 (ID $id); set it to draft and stop"; "${W[@]}" post update "$id" --post_status=draft >/dev/null 2>&1; restore; exit 1; fi
  echo "   created wp_block $1 (ID $id)"
}
mk aw-home-content "Home: animal welfare information" home-block.html
mk aw-side-default-card "Sidebar: default card" side-block.html
cp -p "$T/includes/home.php" "$B/home.php.bak" && cp -p "$T/includes/campaign-tools.php" "$B/campaign-tools.php.bak" || { echo "   ABORT: backup failed"; restore; exit 1; }
echo "   backup written to $1"
cp "$B/home.php.new" "$T/includes/home.php" && cp "$B/campaign-tools.php.new" "$T/includes/campaign-tools.php" || { echo "   ABORT: swap failed"; restore; exit 1; }
echo "   PHP swapped"
out=$(AW_B="$B" "${W[@]}" eval-file "$B/render-check.php" 2>/dev/null)
echo "$out" | sed 's/^/   /'
if echo "$out" | grep -q '^RENDER_OK'; then echo "   render check ok"; else echo "   render check FAILED"; restore; exit 1; fi
