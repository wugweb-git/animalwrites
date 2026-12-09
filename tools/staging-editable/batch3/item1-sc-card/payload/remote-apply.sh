#!/usr/bin/env bash
# Arg 1: backup dir on the server (contains home-new.php uploaded beforehand and expected-before.sha256).
set -euo pipefail
B="$1"
cd "$HOME/domains/staging.animalwrites.in/public_html" || exit 1
T="wp-content/themes/kits-by-wugweb"
want="$(cut -c1-64 "$B/expected-before.sha256")"
have="$(sha256sum "$T/includes/home.php" | cut -c1-64)"
[ "$want" = "$have" ] || { echo "   ABORT: home.php changed since it was reviewed (sha $have)"; exit 1; }
cp -p "$T/includes/home.php" "$B/home.php"
echo "   backup: $B/home.php"
php -l "$B/home-new.php" >/dev/null || { echo "   ABORT: php -l failed on the new file"; exit 1; }
echo "   php -l ok"
cp "$B/home-new.php" "$T/includes/home.php"
out="$(wp --skip-plugins=mailweb,updraftplus eval 'echo aw_block_home_sc();' 2>/dev/null || true)"
if printf '%s' "$out" | grep -q 'aw-sc-t' && ! printf '%s' "$out" | grep -q '17 Nov'; then
  echo "   render check ok: card renders, no date in the text"
else
  cp -p "$B/home.php" "$T/includes/home.php"
  echo "   render check FAILED: home.php restored from backup"; exit 1
fi
