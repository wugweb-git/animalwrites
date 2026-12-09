#!/usr/bin/env bash
# Read-only render check for the campaign breadcrumb fix on STAGING. Changes nothing.
#   bash docs/staging-breadcrumb-fix/checks-breadcrumb.sh
# Each post is rendered in its own request (RankWeb caches the trail per request), with the main query set
# up as it is on a real page view. Without that, the trail is empty and the check reports false failures.
set -uo pipefail
HOST="${AW_SSH_HOST:-u544169507@46.28.45.135}"
PORT="${AW_SSH_PORT:-65002}"
KEY="${AW_SSH_KEY:-$HOME/.ssh/hostinger_aw}"
SITE='domains/staging.animalwrites.in/public_html'
ssh -i "$KEY" -p "$PORT" -o ConnectTimeout=20 "$HOST" bash -s <<REMOTE
cd ~/$SITE
echo "== inline style"
wp eval 'do_action( "wp_enqueue_scripts" ); \$s = wp_styles()->get_data( "aw-breadcrumb-fix", "after" ); echo \$s ? "  present\n" : "  MISSING\n";' 2>/dev/null
for id in 23202 38079; do
  echo "== #\$id"
  wp eval '
    global \$wp_query, \$post;
    \$id = '"\$id"';
    \$wp_query = new WP_Query( array( "p" => \$id, "post_type" => "any" ) );
    \$wp_query->the_post(); \$post = get_post( \$id );
    \$html = rankweb_breadcrumbs_html();
    \$home = strpos( \$html, "rankweb-crumbs-home" ) !== false;
    \$hub  = preg_match( "/<a href=\"([^\"]*)\">Campaign Hub<\/a>/", \$html, \$m ) ? \$m[1] : "(none)";
    \$exp  = get_permalink( get_page_by_path( "campaigns" ) );
    echo "  home crumb: ", ( \$home ? "ok" : "MISSING" ), "\n";
    echo "  Campaign Hub -> ", \$hub, ( \$hub === \$exp ? " ok" : " (expected " . \$exp . ")" ), "\n";
  ' 2>/dev/null
done
REMOTE
