#!/usr/bin/env bash
# Findability port for STAGING ONLY (staging.animalwrites.in). Run from the repo root.
#   Dry run (default): checks the server still matches this kit and prints the plan.
#                      Changes nothing on the site (no backup is made in a dry run).
#   Apply:             APPLY=1 bash docs/staging-findability/apply-findability.sh
#   Rollback:          ROLLBACK=<backup-dir-name> bash docs/staging-findability/apply-findability.sh
# Changes: parts/header.html (menu), theme.json (customTemplates only), templates/page-landing.html
# and page-info.html (new), and the content of Home (57), Media & PR (8811), Opportunities (8941):
# link groups added, nothing else. Refuses if any target changed since the kit was made.
set -euo pipefail

HOST="${AW_SSH_HOST:-u544169507@46.28.45.135}"
PORT="${AW_SSH_PORT:-65002}"
KEY="${AW_SSH_KEY:-$HOME/.ssh/hostinger_aw}"
SITE='domains/staging.animalwrites.in/public_html'     # relative to the home directory
TH='wp-content/themes/kits-by-wugweb'                   # relative to the site root
STAMP="$(date +%Y%m%d-%H%M%S)"
BACKUP="aw-backups/findability-${STAMP}"               # relative to the home directory
KIT_DIR="$(cd "$(dirname "$0")" && pwd)/after"
SSH=(ssh -i "$KEY" -p "$PORT" -o ConnectTimeout=20 "$HOST")

# Expected server state: sha256 of the two theme files; PHP hash('sha256') of post_content.
EXP_HEADER='76c72c91502d9c051159484fd4c4bf629d75f3119d3a921ed0aa0cc1d4f96af1'
EXP_THEME='e5656b3752698b25b80795c6b85af6a69e1c564431259a13210394087be33a92'
EXP_57='eb120ca11f86eef666e1688a68c40148f99aba7572da63d7939fd78f8877c1fc'
EXP_8811='91613ed6199d1c0da48eb8cf71762611ffa7d3c6269d7018c607b87aae5206d6'
EXP_8941='1a72375dc4fd129101d8e498d031a9b40390cec43be98ab0b3944753fe0fa3d7'

if [ -n "${ROLLBACK:-}" ]; then
  echo "Rolling back from ~/aw-backups/${ROLLBACK} ..."
  "${SSH[@]}" bash -s <<REMOTE
set -e
cd ~/$SITE
test "\$(wp option get home)" = "https://staging.animalwrites.in" || { echo "NOT STAGING, stop"; exit 1; }
B=~/aw-backups/${ROLLBACK}
test -d "\$B" || { echo "no backup \$B"; exit 1; }
cp -p "\$B/header.html" $TH/parts/header.html
cp -p "\$B/theme.json" $TH/theme.json
mkdir -p ~/aw-backups/findability-new-files-${ROLLBACK}
for t in page-landing page-info; do [ -f $TH/templates/\$t.html ] && mv $TH/templates/\$t.html ~/aw-backups/findability-new-files-${ROLLBACK}/; done
for id in 57 8811 8941; do wp post update "\$id" "\$B/content-\$id.html" >/dev/null && echo "restored content \$id"; done
wp cache flush >/dev/null 2>&1 || true
echo "rollback done"
REMOTE
  exit 0
fi

# 1. Preflight (read-only): the server must still be the version this kit was made from.
"${SSH[@]}" bash -s <<REMOTE
set -e
cd ~/$SITE
test "\$(wp option get home)" = "https://staging.animalwrites.in" || { echo "NOT STAGING, stop"; exit 1; }
check() { got=\$(sha256sum "\$2" | cut -d' ' -f1); [ "\$got" = "\$3" ] || { echo "CHANGED since kit: \$1"; exit 1; }; echo "ok \$1"; }
check header $TH/parts/header.html $EXP_HEADER
check theme $TH/theme.json $EXP_THEME
for pair in 57:$EXP_57 8811:$EXP_8811 8941:$EXP_8941; do
  id=\${pair%%:*}; exp=\${pair#*:}
  got=\$(wp eval "echo hash('sha256', get_post(\$id)->post_content);" 2>/dev/null)
  [ "\$got" = "\$exp" ] || { echo "CHANGED since kit: post \$id"; exit 1; }
  echo "ok post \$id"
done
if [ -e $TH/templates/page-landing.html ] || [ -e $TH/templates/page-info.html ]; then echo "new templates already exist, stop"; exit 1; fi
REMOTE

if [ "${APPLY:-0}" != "1" ]; then
  echo
  echo "DRY RUN. Preflight passed. Nothing changed on the site."
  echo "Plan (backup would be ~/$BACKUP):"
  echo "  parts/header.html  primary: Directory, Campaigns, News, Library, Media & PR, Opportunities, Get help"
  echo "                     More: Resources, About, Volunteer, Contact, Search. Legal links out of the menu."
  echo "  theme.json         customTemplates: + page-landing, + page-info (nothing else)"
  echo "  templates/         + page-landing.html (full width, no title), + page-info.html (760px, title)"
  echo "  content 57 Home    + link group after the hero: Opportunities, Media & PR"
  echo "  content 8811       + link group at the end: Library, News"
  echo "  content 8941       + link group at the end: Volunteer, Directory"
  echo "To apply: APPLY=1 bash docs/staging-findability/apply-findability.sh"
  exit 0
fi

# 2. Backup on the server (the files, the three pages, the unused nav post 35150 for the record).
"${SSH[@]}" bash -s <<REMOTE
set -e
cd ~/$SITE
mkdir -p ~/$BACKUP
cp -p $TH/parts/header.html ~/$BACKUP/header.html
cp -p $TH/theme.json ~/$BACKUP/theme.json
for id in 57 8811 8941 35150; do wp post get "\$id" --field=post_content > ~/$BACKUP/content-\$id.html; done
echo "backed up to ~/$BACKUP"
REMOTE

# 3. Upload the kit (tarball from this checkout) and apply.
TMP="$(mktemp -d)"
tar -C "$KIT_DIR/.." -czf "$TMP/kit.tgz" after
scp -i "$KEY" -P "$PORT" "$TMP/kit.tgz" "$HOST:aw-findability-kit-${STAMP}.tgz"
rm -rf "$TMP"

"${SSH[@]}" bash -s <<REMOTE
set -e
cd ~/$SITE
mkdir -p ~/aw-findability-${STAMP} && tar -xzf ~/aw-findability-kit-${STAMP}.tgz -C ~/aw-findability-${STAMP}
K=~/aw-findability-${STAMP}/after
cp "\$K/parts/header.html" $TH/parts/header.html
cp "\$K/theme.json" $TH/theme.json
cp "\$K/templates/page-landing.html" "\$K/templates/page-info.html" $TH/templates/
for id in 57 8811 8941; do wp post update "\$id" "\$K/content/\$id.html" >/dev/null && echo "updated content \$id"; done
wp cache flush >/dev/null 2>&1 || true
php -r 'exit(json_decode(file_get_contents("$TH/theme.json"), true) === null ? 1 : 0);' && echo "theme.json parses"
echo "applied"
REMOTE
echo "Backup on the server: ~/$BACKUP. Next: bash docs/staging-findability/checks.sh"
