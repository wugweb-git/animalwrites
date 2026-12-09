#!/usr/bin/env bash
# Applies batch 4 item 2 (native blocks) on staging. Arg 1: scratch dir under $HOME with the uploaded payload.
# Creates the two wp_blocks (refuses if a slug exists), backs up three files, swaps them in, renders the real functions,
# compares, and restores everything on any failure.
set -uo pipefail
B="$HOME/$1"; T="wp-content/themes/kits-by-wugweb"
cd "$HOME/domains/staging.animalwrites.in/public_html" || exit 1
W=(wp --skip-plugins=mailweb,updraftplus)
block_id() { "${W[@]}" post list --post_type=wp_block --name="$1" --post_status=any --format=ids 2>/dev/null | head -n 1; }
restore() {
  for f in site.php home.php campaign-tools.php; do
    case "$f" in site.php) p="$T/site.php" ;; home.php) p="$T/includes/home.php" ;; campaign-tools.php) p="$T/includes/campaign-tools.php" ;; esac
    [ -f "$B/$f.bak" ] && cp -p "$B/$f.bak" "$p" && echo "   restored $f"
  done
  [ -f "$B/native-blocks.created" ] && rm -f "$T/includes/native-blocks.php" && echo "   removed includes/native-blocks.php"
  for s in aw-home-content aw-side-default-card; do
    id=$(block_id "$s"); [ -n "$id" ] && "${W[@]}" post update "$id" --post_status=draft >/dev/null 2>&1 && echo "   $s set to draft"
  done
}
for n in 1 2 3; do
  want=$(sed -n "${n}p" "$B/expected-before.sha256" | awk '{print $1}'); f=$(sed -n "${n}p" "$B/expected-before.sha256" | awk '{print $2}')
  case "$f" in site.php) p="$T/site.php" ;; home.php) p="$T/includes/home.php" ;; campaign-tools.php) p="$T/includes/campaign-tools.php" ;; esac
  [ "$(sha256sum "$p" | awk '{print $1}')" = "$want" ] || { echo "   ABORT: $f changed since review"; exit 1; }
done
[ ! -e "$T/includes/native-blocks.php" ] || { echo "   ABORT: includes/native-blocks.php already exists"; exit 1; }
[ "$(grep -rl 'aw_native_' "$T" | wc -l | tr -d ' ')" = "0" ] || { echo "   ABORT: aw_native_ already defined"; exit 1; }
for f in site.php.new home.php.new campaign-tools.php.new native-blocks.php; do php -l "$B/$f" >/dev/null || { echo "   ABORT: php -l failed on $f"; exit 1; }; done
echo "   reviewed files match; php -l ok"
for s in aw-home-content aw-side-default-card; do [ -z "$(block_id "$s")" ] || { echo "   ABORT: wp_block $s already exists"; exit 1; }; done
mk() {
  id=$("${W[@]}" post create --post_type=wp_block --post_name="$1" --post_title="$2" --post_status=publish --post_content="$(cat "$B/$3")" --porcelain 2>/dev/null)
  if [ -z "$id" ]; then echo "   ABORT: could not create $1"; restore; exit 1; fi
  got=$("${W[@]}" post get "$id" --field=post_name 2>/dev/null)
  if [ "$got" != "$1" ]; then echo "   ABORT: slug came back as '$got' (ID $id); set to draft"; "${W[@]}" post update "$id" --post_status=draft >/dev/null 2>&1; restore; exit 1; fi
  echo "   created wp_block $1 (ID $id)"
}
mk aw-home-content "Home: animal welfare information" home-block.html || exit 1
mk aw-side-default-card "Sidebar: default card" side-block.html || exit 1
cp -p "$T/site.php" "$B/site.php.bak" && cp -p "$T/includes/home.php" "$B/home.php.bak" && cp -p "$T/includes/campaign-tools.php" "$B/campaign-tools.php.bak" || { echo "   ABORT: backup failed"; restore; exit 1; }
echo "   backup written to $1"
cp "$B/native-blocks.php" "$T/includes/native-blocks.php" && touch "$B/native-blocks.created" && cp "$B/site.php.new" "$T/site.php" && cp "$B/home.php.new" "$T/includes/home.php" && cp "$B/campaign-tools.php.new" "$T/includes/campaign-tools.php" || { echo "   ABORT: swap failed"; restore; exit 1; }
echo "   files swapped"
out=$(AW_B="$B" "${W[@]}" eval-file "$B/render-check.php" 2>/dev/null); [ -n "$out" ] || { echo "   render FAILED (no output)"; restore; exit 1; }
cmp_out=$(AW_B="$B" "${W[@]}" eval-file "$B/compare.php" 2>/dev/null)
echo "$cmp_out" | sed 's/^/   /'
if echo "$cmp_out" | grep -q '^COMPARE_OK'; then echo "   compare ok"; else echo "   compare FAILED: restoring"; restore; exit 1; fi
