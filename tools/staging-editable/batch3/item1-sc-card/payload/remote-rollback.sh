#!/usr/bin/env bash
set -euo pipefail
B="$1"; [ -f "$B/home.php" ] || { echo "no backup in $B"; exit 1; }
cd "$HOME/domains/staging.animalwrites.in/public_html" || exit 1
cp -p "$B/home.php" "wp-content/themes/kits-by-wugweb/includes/home.php" && echo "   restored includes/home.php from $B"
