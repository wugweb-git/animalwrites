#!/bin/sh
# Port the campaign blocks, the error centre, the pattern gallery groups and the item-FAQ fix into staging's
# current (flattened) kits-by-wugweb theme. Plan: docs/port-plan-campaign-blocks-to-staging.md.
#
# Usage: port-campaign-blocks-to-staging.sh STAGING_THEME_DIR REPO_THEME_DIR BACKUP_DIR
#   STAGING_THEME_DIR  the live theme folder on staging (wp-content/themes/kits-by-wugweb), edited in place
#   REPO_THEME_DIR     themes/kits-by-wugweb of the ship commit (e.g. git archive of the branch head)
#   BACKUP_DIR         new, empty folder; every file that is changed is copied here first
#
# Every edit stops the script if the line it expects is not there. Nothing is deleted. POSIX sh, no perl or python:
# uses head, tail, sed, awk, cat, grep, cp, mv only. Run once; re-running stops at the "already on staging" check.
set -eu

STG=${1:?staging theme dir}
REPO=${2:?repo theme dir (themes/kits-by-wugweb)}
BACK=${3:?backup dir (new, empty)}

die() { echo "STOP: $*" >&2; exit 1; }
[ -d "$STG" ] || die "no staging theme dir: $STG"
[ -d "$REPO" ] || die "no repo theme dir: $REPO"
[ ! -e "$BACK" ] || die "backup dir must not exist: $BACK"
mkdir -p "$BACK"

# ---- 0. preconditions: new paths must be absent on staging; anchors must match -------------------------------
for p in blocks/campaign blocks/error-centre inc/campaign-blocks.php inc/error-page-block.php patterns/campaign-lab-rules-2026.php; do
	[ ! -e "$STG/$p" ] || die "already on staging, not ported: $p"
done
[ "$(sed -n 21p "$STG/functions.php")" = "require_once get_template_directory() . '/inc/blocks.php';" ] || die "functions.php line 21 is not the blocks.php require"
case "$(sed -n 3p "$STG/templates/404.html")" in '<!-- wp:group {"tagName":"main"'*) ;; *) die "404.html line 3 is not the main group";; esac
[ "$(sed -n 27p "$STG/templates/404.html")" = "<!-- /wp:group -->" ] || die "404.html line 27 is not the group close"
[ "$(sed -n 23p "$STG/content/hub-blocks.php" | grep -c "return (array) apply_filters( 'aw_hub_blocks'")" = 1 ] || die "hub-blocks.php line 23 is not the aw_hub_blocks return"
[ "$(sed -n 66p "$STG/content/hub-blocks.php")" = "	) );" ] || die "hub-blocks.php line 66 is not the closing ) );"
[ "$(sed -n 240p "$STG/site.php")" = "function kits_site_pattern_category() {" ] || die "site.php line 240 is not kits_site_pattern_category"
[ "$(sed -n 241p "$STG/site.php")" = "	register_block_pattern_category( 'animal-writes', array( 'label' => __( 'Animal Writes', 'kits-by-wugweb' ) ) );" ] || die "site.php line 241 is not the animal-writes category"
[ "$(grep -c "^ \* Categories:" "$STG/patterns/campaign.php")" = 1 ] || die "campaign.php has no single Categories line"
[ "$(grep -c '"className":"aw-camp-hero"' "$STG/patterns/campaign.php")" = 1 ] || die "campaign.php hero group not found once"

# ---- 1. backups: every file this script changes ----------------------------------------------------------------
PATS="animal-law aw-content aw-default-card aw-lab aw-pair aw-sc aw1-story campaign festive find-help guide-cta help-now hero home-share hub-campaigns hub-directory hub-library hub-news hub-opportunities hub-press hub-resources learn people-about people-row rabies-card take-part-cards take-part volunteer-banner whats-happening"
mkdir -p "$BACK/patterns"
for f in functions.php site.php content/hub-blocks.php templates/404.html patterns/campaign.php; do
	mkdir -p "$BACK/$(dirname "$f")"; cp -p "$STG/$f" "$BACK/$f"
done
for p in $PATS; do cp -p "$STG/patterns/$p.php" "$BACK/patterns/$p.php"; done
echo "backed up to $BACK"

# ---- 2. new files (copied from the repo; none exist on staging) -------------------------------------------------
cp -R "$REPO/blocks/campaign" "$STG/blocks/campaign"
cp -R "$REPO/blocks/error-centre" "$STG/blocks/error-centre"
cp -p "$REPO/inc/campaign-blocks.php" "$STG/inc/campaign-blocks.php"
cp -p "$REPO/inc/error-page-block.php" "$STG/inc/error-page-block.php"
cp -p "$REPO/assets/site/patterns/campaign-lab-rules-2026.php" "$STG/patterns/campaign-lab-rules-2026.php"
echo "new files copied"

# ---- 3. functions.php: two requires after the blocks.php require (line 21) ---------------------------------------
REQS=$(grep -E "require_once get_template_directory\(\) \. '/inc/(campaign-blocks|error-page-block)\.php';" "$REPO/functions.php")
[ "$(printf '%s\n' "$REQS" | grep -c require_once)" = 2 ] || die "repo functions.php: expected 2 campaign requires"
{ head -n 21 "$STG/functions.php"; printf '%s\n' "$REQS"; tail -n +22 "$STG/functions.php"; } > "$STG/functions.php.port"
mv -f "$STG/functions.php.port" "$STG/functions.php"
echo "functions.php: 2 requires added after line 21"

# ---- 4. site.php: the six pattern categories replace the one animal-writes line (241) ----------------------------
CATS=$(grep "register_block_pattern_category(" "$REPO/assets/site/site.php")
[ "$(printf '%s\n' "$CATS" | grep -c register_block_pattern_category)" = 6 ] || die "repo site.php: expected 6 pattern categories"
{ head -n 240 "$STG/site.php"; printf '%s\n' "$CATS"; tail -n +242 "$STG/site.php"; } > "$STG/site.php.port"
mv -f "$STG/site.php.port" "$STG/site.php"
echo "site.php: 6 pattern categories registered (was 1)"

# ---- 5. templates/404.html: the main group (staging lines 3-27) becomes the repo's error-centre group (repo lines 3-5)
[ "$(sed -n 3p "$REPO/assets/site/templates/404.html")" = "$(sed -n 3p "$STG/templates/404.html")" ] || die "404 group open line differs from repo; review before porting"
{ head -n 2 "$STG/templates/404.html"; sed -n 3,5p "$REPO/assets/site/templates/404.html"; tail -n +28 "$STG/templates/404.html"; } > "$STG/templates/404.html.port"
mv -f "$STG/templates/404.html.port" "$STG/templates/404.html"
echo "templates/404.html: main group replaced by the error-centre block"

# ---- 6. content/hub-blocks.php: keep the list in a variable, pass it through rankweb_hub_blocks (item-faq) -----------
{
	head -n 22 "$STG/content/hub-blocks.php"
	sed -n 23p "$STG/content/hub-blocks.php" | sed 's/return (array) apply_filters( .aw_hub_blocks., array(/$kits_hub_blocks = (array) apply_filters( '"'"'aw_hub_blocks'"'"', array(/'
	sed -n 24,66p "$STG/content/hub-blocks.php"
	printf '\t// RankWeb 2.7.0 adds animal-writes/item-faq through rankweb_hub_blocks (the FAQ module); pass the list through it.\n'
	printf "\treturn (array) apply_filters( 'rankweb_hub_blocks', \$kits_hub_blocks );\n"
	tail -n +67 "$STG/content/hub-blocks.php"
} > "$STG/content/hub-blocks.php.port"
mv -f "$STG/content/hub-blocks.php.port" "$STG/content/hub-blocks.php"
echo "content/hub-blocks.php: rankweb_hub_blocks pass-through added"

# ---- 7. patterns/campaign.php: hero group wrapped in the block (depth-counted), Categories from the repo ------------
awk '
/^<!-- wp:group [{]"align":"full","className":"aw-camp-hero"/ && !o { print "<!-- wp:animal-writes/campaign-hero {\"tone\":\"none\"} -->"; o=1; ins=1; depth=1; print; next }
ins && /^<!-- wp:group/ { depth++; print; next }
ins && /^<!-- \/wp:group -->/ { depth--; print; if (depth==0) { print "<!-- /wp:animal-writes/campaign-hero -->"; ins=0 }; next }
{ print }
END { if (!o) exit 4 }' "$STG/patterns/campaign.php" > "$STG/patterns/campaign.php.port" || die "campaign.php: hero group not wrapped"
mv -f "$STG/patterns/campaign.php.port" "$STG/patterns/campaign.php"
echo "patterns/campaign.php: hero wrapped in animal-writes/campaign-hero"

# ---- 8. Categories line of each of the 29 patterns: the repo's line only (the rest of each file is left as it is on staging) ----
for p in $PATS; do
	NEW=$(grep -m1 "^ \* Categories:" "$REPO/assets/site/patterns/$p.php")
	case "$NEW" in *'|'*|*'&'*) die "Categories value has a sed-special character: $p";; esac
	[ "$(grep -c "^ \* Categories:" "$STG/patterns/$p.php")" = 1 ] || die "patterns/$p.php: not exactly one Categories line"
	sed "s|^ \* Categories:.*|$NEW|" "$STG/patterns/$p.php" > "$STG/patterns/$p.php.port"
	mv -f "$STG/patterns/$p.php.port" "$STG/patterns/$p.php"
done
echo "patterns: Categories line set on 29 files"

# ---- 9. php -l on every file this script wrote --------------------------------------------------------------------
fail=0
for f in functions.php site.php content/hub-blocks.php templates/404.html patterns/campaign.php inc/campaign-blocks.php inc/error-page-block.php blocks/campaign/render.php blocks/error-centre/render.php; do
	case "$f" in *.php) php -l "$STG/$f" >/dev/null || { echo "php -l FAILED: $f" >&2; fail=1; };; esac
done
for p in $PATS campaign-lab-rules-2026; do php -l "$STG/patterns/$p.php" >/dev/null || { echo "php -l FAILED: patterns/$p.php" >&2; fail=1; }; done
[ "$fail" = 0 ] || die "php -l failed: restore from $BACK"
echo "php -l: all clean"
echo "done. Next: wp cache flush, then the checks in the plan. Rollback: docs/port-plan-campaign-blocks-to-staging.md section 6.5."
