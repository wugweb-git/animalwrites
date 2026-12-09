#!/usr/bin/env bash
# Home option A for STAGING ONLY (staging.animalwrites.in). Run from the repo root.
#   Dry run (default): preflight + plan, changes nothing on the site.
#   Apply:             APPLY=1 bash docs/staging-home-optA/apply-home-optA.sh
#   Rollback:          ROLLBACK=<backup-name> bash docs/staging-home-optA/apply-home-optA.sh
# Changes (only these three):
#   templates/front-page.html  -> header part + main(post-content) + newsletter + footer
#   page 57 post_content       -> every current Home section, as blocks, in the same order
#   wp_block 12750             -> "Need help now", expanded (was a one-line theme pattern reference)
set -euo pipefail

HOST="${AW_SSH_HOST:-u544169507@46.28.45.135}"
PORT="${AW_SSH_PORT:-65002}"
KEY="${AW_SSH_KEY:-$HOME/.ssh/hostinger_aw}"
SITE='domains/staging.animalwrites.in/public_html'
TH='wp-content/themes/kits-by-wugweb'
STAMP="$(date +%Y%m%d-%H%M%S)"
BACKUP="aw-backups/home-optA-${STAMP}"
KIT="$(cd "$(dirname "$0")" && pwd)"
SSH=(ssh -i "$KEY" -p "$PORT" -o ConnectTimeout=20 "$HOST")

EXP_FRONT_SHA=$(shasum -a 256 "$KIT/before/front-page.html" | cut -d' ' -f1)
EXP_57_MD5=$(md5 -q "$KIT/before/57.html")
EXP_12750_MD5=$(md5 -q "$KIT/before/12750.html")

# PHP is sent base64-encoded so no shell quoting can mangle it.
PHP_PRE=$(cat <<'PHP'
$t = file_get_contents(get_template_directory() . '/templates/front-page.html');
preg_match('/<main class="wp-block-group kit-static">(.*)<\/main>/s', $t, $m);
echo hash('sha256', do_blocks($m[1]));
PHP
)
PHP_POST=$(cat <<'PHP'
echo hash('sha256', do_blocks(get_post(57)->post_content));
PHP
)
PHP_MD5_57='echo md5(get_post(57)->post_content);'
PHP_MD5_12750='echo md5(get_post(12750)->post_content);'
b64() { printf '%s' "$1" | base64 | tr -d '\n'; }
B64_PRE=$(b64 "$PHP_PRE"); B64_POST=$(b64 "$PHP_POST")
B64_M57=$(b64 "$PHP_MD5_57"); B64_M12750=$(b64 "$PHP_MD5_12750")

if [ -n "${ROLLBACK:-}" ]; then
  echo "Rolling back from ~/aw-backups/${ROLLBACK} ..."
  "${SSH[@]}" "SITE_DIR='$SITE' TH='$TH' BK='aw-backups/${ROLLBACK}' bash -s" <<'REMOTE'
set -e
cd ~/"$SITE_DIR"
test "$(wp option get home)" = "https://staging.animalwrites.in" || { echo "NOT STAGING, stop"; exit 1; }
test -f ~/"$BK/57.html" && test -f ~/"$BK/12750.html" && test -f ~/"$BK/front-page.html" || { echo "backup incomplete: $BK"; exit 1; }
cp -p ~/"$BK/front-page.html" "$TH/templates/front-page.html"
wp post update 57 ~/"$BK/57.html" >/dev/null
wp post update 12750 ~/"$BK/12750.html" >/dev/null
wp cache flush >/dev/null 2>&1 || true
echo "rollback done"
REMOTE
  exit 0
fi

# 1. Preflight (read-only).
"${SSH[@]}" "SITE_DIR='$SITE' TH='$TH' EXP_FRONT='$EXP_FRONT_SHA' EXP57='$EXP_57_MD5' EXP12750='$EXP_12750_MD5' M57='$B64_M57' M12750='$B64_M12750' PRE='$B64_PRE' bash -s" <<'REMOTE'
set -e
cd ~/"$SITE_DIR"
test "$(wp option get home)" = "https://staging.animalwrites.in" || { echo "NOT STAGING, stop"; exit 1; }
got=$(sha256sum "$TH/templates/front-page.html" | cut -d' ' -f1)
[ "$got" = "$EXP_FRONT" ] || { echo "CHANGED since kit: templates/front-page.html"; exit 1; }
echo "ok front-page.html matches the kit"
n=$(wp post list --post_type=wp_template --name=front-page --format=count 2>/dev/null | tail -1)
[ "$n" = "0" ] || { echo "a DB copy of the front-page template exists ($n); stop"; exit 1; }
echo "ok no DB copy of front-page"
m=$(wp eval "$(printf '%s' "$M57" | base64 -d)" 2>/dev/null | tail -1)
[ "$m" = "$EXP57" ] || { echo "CHANGED since kit: page 57 content"; exit 1; }
echo "ok page 57 content matches the kit"
m=$(wp eval "$(printf '%s' "$M12750" | base64 -d)" 2>/dev/null | tail -1)
[ "$m" = "$EXP12750" ] || { echo "CHANGED since kit: wp_block 12750 content"; exit 1; }
echo "ok wp_block 12750 matches the kit"
pre=$(wp eval "$(printf '%s' "$PRE" | base64 -d)" 2>/dev/null | tail -1)
echo "PRE_RENDER_SHA256 $pre"
REMOTE

if [ "${APPLY:-0}" != "1" ]; then
  echo
  echo "DRY RUN. Preflight passed. Nothing changed on the site."
  echo "  templates/front-page.html : replaced (header part, main with post-content, newsletter, footer)"
  echo "  page 57                   : Home sections as blocks, same order, Need help now as wp:block ref 12750"
  echo "  wp_block 12750            : expanded help-now markup (same look)"
  echo "To apply: APPLY=1 bash docs/staging-home-optA/apply-home-optA.sh"
  exit 0
fi

# 2. Backup on the server (outside public_html), then install, then verify.
"${SSH[@]}" "SITE_DIR='$SITE' TH='$TH' BK='$BACKUP' bash -s" <<'REMOTE'
set -e
cd ~/"$SITE_DIR"
mkdir -p ~/"$BK"
wp eval 'file_put_contents(getenv("HOME")."/".getenv("BK")."/57.html", get_post(57)->post_content);' >/dev/null
wp eval 'file_put_contents(getenv("HOME")."/".getenv("BK")."/12750.html", get_post(12750)->post_content);' >/dev/null
cp -p "$TH/templates/front-page.html" ~/"$BK/front-page.html"
echo "backup written to ~/$BK"
REMOTE

B64_57=$(base64 < "$KIT/after/content/57.html" | tr -d '\n')
B64_12750=$(base64 < "$KIT/after/content/12750.html" | tr -d '\n')
B64_FRONT=$(base64 < "$KIT/after/templates/front-page.html" | tr -d '\n')
"${SSH[@]}" "SITE_DIR='$SITE' TH='$TH' BK='$BACKUP' N57='$B64_57' N12750='$B64_12750' NFRONT='$B64_FRONT' POST='$B64_POST' PRE='$B64_PRE' bash -s" <<'REMOTE'
set -e
cd ~/"$SITE_DIR"
printf '%s' "$N57" | base64 -d > ~/"$BK/new-57.html"
printf '%s' "$N12750" | base64 -d > ~/"$BK/new-12750.html"
printf '%s' "$NFRONT" | base64 -d > ~/"$BK/new-front-page.html"
printf '%s' "$PRE" | base64 -d > ~/"$BK/pre.php"
printf '%s' "$POST" | base64 -d > ~/"$BK/post.php"
wp eval "$(cat ~/"$BK/pre.php")" 2>/dev/null | tail -1 > ~/"$BK/PRE_RENDER_SHA256"
wp post update 12750 ~/"$BK/new-12750.html" >/dev/null
wp post update 57 ~/"$BK/new-57.html" >/dev/null
cp ~/"$BK/new-front-page.html" "$TH/templates/front-page.html"
wp cache flush >/dev/null 2>&1 || true
post=$(wp eval "$(cat ~/"$BK/post.php")" 2>/dev/null | tail -1)
pre=$(cat ~/"$BK/PRE_RENDER_SHA256")
echo "PRE  $pre"
echo "POST $post"
if [ "$pre" = "$post" ]; then echo "RENDER MATCH: Home main content renders identically"; else echo "RENDER MISMATCH: run the rollback"; exit 2; fi
REMOTE
echo "Rollback if needed: ROLLBACK=home-optA-${STAMP} bash docs/staging-home-optA/apply-home-optA.sh"
