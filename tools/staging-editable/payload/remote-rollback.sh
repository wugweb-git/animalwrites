#!/usr/bin/env bash
# Restore from a backup dir made by remote-edit.sh. Arg 1: backup dir on the server.
set -euo pipefail
B="$1"
[ -f "$B/footer.html" ] || { echo "no backup in $B"; exit 1; }
cd "$HOME/domains/staging.animalwrites.in/public_html" || exit 1
T="wp-content/themes/kits-by-wugweb"
cp -p "$B/footer.html" "$T/parts/footer.html"; echo "   restored parts/footer.html"
cp -p "$B/site.php" "$T/site.php"; echo "   restored site.php"
cp -p "$B/help-now.php" "$T/patterns/help-now.php"; echo "   restored patterns/help-now.php"
rm -f "$T/includes/footer-inline.php"; echo "   removed includes/footer-inline.php"
