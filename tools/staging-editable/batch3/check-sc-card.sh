#!/usr/bin/env bash
# Read-only. Checks the Supreme Court card inputs on staging. Makes no change.
set -euo pipefail
: "${SSH_TARGET:?}"; : "${SSH_PORT:?}"; : "${SSH_KEY:?}"
ssh -o LogLevel=ERROR -i "$SSH_KEY" -p "$SSH_PORT" "$SSH_TARGET" "bash -s" <<'REMOTE'
cd "$HOME/domains/staging.animalwrites.in/public_html" || exit 1
W="wp --skip-plugins=mailweb,updraftplus --skip-themes"
ID=23225
echo "post $ID status: $($W post get $ID --field=post_status 2>/dev/null)"
echo "aw_campaign_close: $($W post meta get $ID aw_campaign_close 2>/dev/null)"
echo "aw_campaign_open: $($W post meta get $ID aw_campaign_open 2>/dev/null)"
echo "aw_campaign_state_override: $($W post meta get $ID aw_campaign_state_override 2>/dev/null)"
for k in aw_campaign_sc_case aw_campaign_sc_heading_open aw_campaign_sc_heading_past aw_campaign_sc_line; do
  v="$($W post meta get $ID $k 2>/dev/null || true)"
  echo "$k: ${v:-<not set, default applies>}"
done
echo "home.php strings (today): $(grep -c 'SMWP (C) 5/2025\|first reports due 17 Nov 2026\|Every High Court must tell' "$HOME/domains/staging.animalwrites.in/public_html/wp-content/themes/kits-by-wugweb/includes/home.php") lines match"
REMOTE
