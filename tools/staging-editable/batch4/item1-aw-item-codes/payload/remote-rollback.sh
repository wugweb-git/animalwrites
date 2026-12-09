#!/usr/bin/env bash
set -euo pipefail
B="$1"; [ -f "$B/site-shims.php" ] || { echo "no backup in $B"; exit 1; }
cd "$HOME/domains/staging.animalwrites.in/public_html" || exit 1
cp -p "$B/site-shims.php" "wp-content/themes/kits-by-wugweb/inc/site-shims.php" && echo "   restored inc/site-shims.php from $B"
