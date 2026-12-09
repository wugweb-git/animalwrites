#!/usr/bin/env bash
# Read-only. Arg 1: scratch dir under $HOME with the uploaded payload. Confirms the reviewed state, checks that no
# existing content uses the marker classes (the filter would change it), then renders the native markup through the
# filter and compares it with the captured before-renders. Writes nothing to the theme or the database.
set -uo pipefail
B="$HOME/$1"; T="wp-content/themes/kits-by-wugweb"
cd "$HOME/domains/staging.animalwrites.in/public_html" || exit 1
W=(wp --skip-plugins=mailweb,updraftplus)
for n in 1 2 3; do
  want=$(sed -n "${n}p" "$B/expected-before.sha256" | awk '{print $1}'); f=$(sed -n "${n}p" "$B/expected-before.sha256" | awk '{print $2}')
  case "$f" in site.php) p="$T/site.php" ;; home.php) p="$T/includes/home.php" ;; campaign-tools.php) p="$T/includes/campaign-tools.php" ;; esac
  now=$(sha256sum "$p" | awk '{print $1}')
  [ "$now" = "$want" ] && echo "$f: matches reviewed state" || echo "$f: DIFFERS from reviewed state"
done
echo "native-blocks.php present on staging: $([ -e "$T/includes/native-blocks.php" ] && echo yes || echo no) (expect no)"
echo "aw_native_ defined in theme: $(grep -rl 'aw_native_' "$T" | wc -l | tr -d ' ') file(s) (expect 0)"
echo "existing content with marker classes: $("${W[@]}" db query "SELECT COUNT(*) FROM wp_posts WHERE post_content LIKE '%aw-native%' OR post_content LIKE '%aw-unwrap%' OR post_content LIKE '%aw-ico--%'" --skip-column-names 2>/dev/null | tail -n 1) (expect 0)"
for s in aw-home-content aw-side-default-card; do
  echo "wp_block $s existing: $("${W[@]}" post list --post_type=wp_block --name="$s" --post_status=any --format=count 2>/dev/null) (expect 0)"
done
AW_B="$B" "${W[@]}" eval-file "$B/roundtrip.php" 2>/dev/null
AW_B="$B" "${W[@]}" eval-file "$B/compare.php" 2>/dev/null
