#!/usr/bin/env bash
# Arg 1: backup dir on the server (contains site-shims.php.new and expected-before.sha256).
set -euo pipefail
B="$1"; T="wp-content/themes/kits-by-wugweb"
cd "$HOME/domains/staging.animalwrites.in/public_html" || exit 1
[ "$(cut -c1-64 "$B/expected-before.sha256")" = "$(sha256sum "$T/inc/site-shims.php" | cut -c1-64)" ] || { echo "   ABORT: site-shims.php changed since review"; exit 1; }
cp -p "$T/inc/site-shims.php" "$B/site-shims.php"; echo "   backup: $B/site-shims.php"
php -l "$B/site-shims.php.new" >/dev/null || { echo "   ABORT: php -l failed"; exit 1; }; echo "   php -l ok"
cp "$B/site-shims.php.new" "$T/inc/site-shims.php"
out="$(wp --skip-plugins=mailweb,updraftplus eval 'echo function_exists("aw_item_codes") && count(aw_item_codes(1)) === 2 ? "ok" : "bad";' 2>/dev/null || true)"
if [ "$out" = "ok" ]; then echo "   stand-in check ok"; else cp -p "$B/site-shims.php" "$T/inc/site-shims.php"; echo "   stand-in check FAILED: restored"; exit 1; fi
