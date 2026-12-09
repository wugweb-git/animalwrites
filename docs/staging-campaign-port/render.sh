#!/usr/bin/env bash
# Runs ON STAGING (piped to bash -s). In-process render via wp-cli, so the login gate does not apply.
# Env: SITE_DIR. Prints one line per page: RENDER <label> <url> <bytes> fatal=<0|1>
# Run it BEFORE and AFTER the apply and compare the byte counts.
set -uo pipefail
cd ~/"$SITE_DIR" || { echo "cannot cd to site"; exit 1; }
test "$(wp option get home)" = "https://staging.animalwrites.in" || { echo "NOT STAGING, stop"; exit 1; }
HOMEURL="https://staging.animalwrites.in"
CAMP="$(wp eval 'echo get_permalink( get_posts( array( "post_type" => "aw_campaign", "post_status" => "publish", "numberposts" => 1 ) )[0] ?? 0 );' 2>/dev/null | tail -1)"
[ "$CAMP" = 0 ] && CAMP=""
PAGES=(
  "home|$HOMEURL/"
  "campaigns|$HOMEURL/campaigns/"
  "campaign-single|$CAMP"
  "news|$HOMEURL/news/"
  "library|$HOMEURL/library/"
  "404|$HOMEURL/no-such-page-kit-check/"
)
for e in "${PAGES[@]}"; do
  label="${e%%|*}"; url="${e#*|}"
  if [ -z "$url" ]; then echo "RENDER $label  (no url found, skipped)"; continue; fi
  out="$(php "$(which wp)" --user=1 --url="$url" eval 'define("WP_USE_THEMES",true); wp(); ob_start(); require ABSPATH.WPINC."/template-loader.php"; $o=ob_get_clean(); echo strlen($o)," fatal=",(int)(stripos($o,"fatal error")!==false),"\n";' 2>/dev/null | tail -1)"
  echo "RENDER $label  $url  ${out:-no output}"
done
