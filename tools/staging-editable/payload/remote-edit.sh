#!/usr/bin/env bash
# Backups, then the three edits. Runs on the server. Arg 1: backup dir (server path, already created).
set -euo pipefail
B="$1"
cd "$HOME/domains/staging.animalwrites.in/public_html" || exit 1
T="wp-content/themes/kits-by-wugweb"
cp -p "$T/parts/footer.html" "$B/footer.html"
cp -p "$T/site.php" "$B/site.php"
cp -p "$T/patterns/help-now.php" "$B/help-now.php"
echo "   backup written: $B"
# 1. footer part (uploaded to $B/new-footer.html beforehand)
cp "$B/new-footer.html" "$T/parts/footer.html" && echo "   parts/footer.html replaced"
# 2. site layer: file (uploaded to $B/footer-inline.php) and one require after the robots-tags line
cp "$B/footer-inline.php" "$T/includes/footer-inline.php" && echo "   includes/footer-inline.php written"
if [ "$(grep -c 'footer-inline.php' "$T/site.php")" = "0" ]; then
  n=$(grep -n "robots-tags.php';" "$T/site.php" | head -1 | cut -d: -f1)
  [ -n "$n" ] || { echo "   ERROR: robots-tags anchor not found; site.php unchanged"; exit 1; }
  sed -i.tmp "${n}a\\
require_once __DIR__ . '/includes/footer-inline.php'; // footer block CSS and copyright year (staging batch 2)" "$T/site.php"
  rm -f "$T/site.php.tmp"
  echo "   require added after line $n of site.php"
else echo "   require already present"; fi
# 3. help-now: hide from the inserter
if [ "$(grep -c '^ \* Inserter: yes' "$T/patterns/help-now.php")" = "1" ]; then
  sed -i.tmp 's/^ \* Inserter: yes/ * Inserter: no/' "$T/patterns/help-now.php"; rm -f "$T/patterns/help-now.php.tmp"
  echo "   help-now: Inserter: no"
else echo "   help-now header not as expected; unchanged"; fi
