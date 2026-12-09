#!/usr/bin/env bash
# Read-only. Arg 1: scratch dir under $HOME with the uploaded payload. Confirms staging is in the reviewed state,
# then runs the template round-trip and the render check. Writes nothing to the database or the theme.
set -uo pipefail
B="$HOME/$1"; T="wp-content/themes/kits-by-wugweb"
cd "$HOME/domains/staging.animalwrites.in/public_html" || exit 1
W=(wp --skip-plugins=mailweb,updraftplus)
h_want=$(sed -n 1p "$B/expected-before.sha256" | awk '{print $1}'); c_want=$(sed -n 2p "$B/expected-before.sha256" | awk '{print $1}')
h_now=$(sha256sum "$T/includes/home.php" | awk '{print $1}'); c_now=$(sha256sum "$T/includes/campaign-tools.php" | awk '{print $1}')
[ "$h_now" = "$h_want" ] && echo "home.php: matches reviewed state" || echo "home.php: DIFFERS from reviewed state"
[ "$c_now" = "$c_want" ] && echo "campaign-tools.php: matches reviewed state" || echo "campaign-tools.php: DIFFERS from reviewed state"
echo "aw_block_template defined elsewhere: $(grep -rl 'function aw_block_template' "$T" | wc -l | tr -d ' ') file(s) (expect 0)"
for s in aw-home-content aw-side-default-card; do
  n=$("${W[@]}" post list --post_type=wp_block --name="$s" --post_status=any --format=count 2>/dev/null)
  echo "wp_block $s existing rows: $n (expect 0)"
done
AW_B="$B" "${W[@]}" eval-file "$B/roundtrip.php" 2>/dev/null
AW_B="$B" "${W[@]}" eval-file "$B/render-check.php" 2>/dev/null
