#!/usr/bin/env bash
# Read-only checks for the findability port on STAGING. Changes nothing.
#   bash docs/staging-findability/checks.sh
# Prints: menu items, template registration, link groups, renders of Home, a hub and a news single.
# The 375 px and 1280 px views cannot be checked from the server: open the URLs listed at the end
# in a signed-in browser at each width.
set -uo pipefail
HOST="${AW_SSH_HOST:-u544169507@46.28.45.135}"
PORT="${AW_SSH_PORT:-65002}"
KEY="${AW_SSH_KEY:-$HOME/.ssh/hostinger_aw}"
SITE='domains/staging.animalwrites.in/public_html'
TH='wp-content/themes/kits-by-wugweb'
ssh -i "$KEY" -p "$PORT" -o ConnectTimeout=20 "$HOST" bash -s <<REMOTE
cd ~/$SITE
echo "== site"; wp option get home 2>/dev/null
echo "== menu (header part): labels in order"
grep -o '<!-- wp:navigation-link {"label":"[^"]*"\|<!-- wp:navigation-submenu {"label":"[^"]*"' $TH/parts/header.html | sed 's/.*"label":"//;s/"$//' | paste -sd'|' -
echo "   expected: Directory|Campaigns|News|Library|Media &amp; PR|Opportunities|Get help|More|Resources|About|Volunteer|Contact|Search"
echo "   legal links in menu (expect 0): \$(grep -c 'kit-menu-legal' $TH/parts/header.html)"
echo "== menu targets resolve to published pages (expect no MISSING)"
for u in /directory/ /campaigns/ /news/ /library/ /press-coverage/ /opportunities/ /help/ /resources/ /about/ /volunteer/ /contact/ /search/; do
  slug=\$(echo "\$u" | tr -d /)
  n=\$(wp post list --post_type=page --post_status=publish --name="\$slug" --format=count 2>/dev/null)
  [ "\$n" = "1" ] && echo "   ok \$u" || echo "   MISSING \$u (count \$n)"
done
echo "== templates"
for t in page-landing page-info; do [ -f $TH/templates/\$t.html ] && echo "   file ok \$t" || echo "   file MISSING \$t"; done
echo "   customTemplates: \$(php -r 'd=json_decode(file_get_contents("$TH/theme.json"),true); echo implode(",", array_column(\$d["customTemplates"],"name"));')"
echo "   pages assigned to new templates (expect 0): \$(wp db query "SELECT COUNT(*) FROM wp_postmeta WHERE meta_key='_wp_page_template' AND meta_value IN ('page-landing','page-info')" --skip-column-names 2>/dev/null)"
echo "== link groups (content)"
wp eval '
\$want = array( 57 => array("/opportunities/","/press-coverage/"), 8811 => array("/library/","/news/"), 8941 => array("/volunteer/","/directory/") );
foreach ( \$want as \$id => \$urls ) { \$c = get_post(\$id)->post_content; foreach ( \$urls as \$u ) echo "   ", \$id, " ", \$u, " ", ( strpos( \$c, "href=\"" . \$u . "\"" ) !== false ? "ok" : "MISSING" ), "\n"; }
' 2>/dev/null
echo "== renders (sha256 of the_content, first 16 hex; Fatal check)"
wp eval '
\$news = get_posts( array( "post_type" => "post", "post_status" => "publish", "numberposts" => 1, "orderby" => "date", "order" => "DESC" ) );
\$ids = array( 57 => "home", 8941 => "hub Opportunities", 8811 => "hub Media & PR", 28162 => "help", 13848 => "lab", \$news[0]->ID => "news single" );
foreach ( \$ids as \$id => \$label ) {
  global \$post; \$post = get_post( \$id ); setup_postdata( \$post );
  \$h = apply_filters( "the_content", \$post->post_content );
  echo "   ", str_pad( \$label, 16 ), " #", \$id, " ", strlen( \$h ), " bytes ", substr( hash( "sha256", \$h ), 0, 16 ), ( stripos( \$h, "fatal" ) !== false ? " FATAL?" : "" ), "\n";
  wp_reset_postdata();
}
' 2>/dev/null
echo "== expected: Home 57 and hub 8941 and 8811 change (new link groups); help 28162 and lab 13848 unchanged"
REMOTE
cat <<'NOTE'

== Check by eye, signed in, at 375 px and 1280 px (the server cannot do this):
   https://staging.animalwrites.in/            Home: menu fits one row or wraps in the menu button; new links after the hero
   https://staging.animalwrites.in/opportunities/   links to Volunteer and Directory at the end
   https://staging.animalwrites.in/press-coverage/  links to Library and News at the end
   any news post                              breadcrumb at top; related block (animal-writes/item-more) may be empty (see the findability doc)
   Press items: not linked. aw_press is not public (public=0), so press items have no URLs. Owner decision needed.
NOTE
