#!/usr/bin/env bash
# Read-only. Prints the current home.php hash, the card's output for the current campaign state, and the stored meta keys.
cd "$HOME/domains/staging.animalwrites.in/public_html" || exit 1
T="wp-content/themes/kits-by-wugweb"
echo "   home.php sha256: $(sha256sum "$T/includes/home.php" | cut -c1-64)"
echo "   card output (current state):"
wp --skip-plugins=mailweb,updraftplus eval 'echo aw_block_home_sc();' 2>/dev/null | sed 's/^/     /' | head -c 2000; echo
for k in aw_campaign_sc_case aw_campaign_sc_heading_open aw_campaign_sc_heading_past aw_campaign_sc_line; do
  v="$(wp --skip-plugins=mailweb,updraftplus --skip-themes post meta get 23225 "$k" 2>/dev/null || true)"
  echo "   meta $k: ${v:-<not set>}"
done
