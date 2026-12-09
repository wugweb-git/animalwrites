#!/usr/bin/env bash
# Read-only render check for the campaign breadcrumb fix on STAGING. Changes nothing.
#   bash docs/staging-breadcrumb-fix/checks-breadcrumb.sh
set -uo pipefail
HOST="${AW_SSH_HOST:-u544169507@46.28.45.135}"
PORT="${AW_SSH_PORT:-65002}"
KEY="${AW_SSH_KEY:-$HOME/.ssh/hostinger_aw}"
SITE='domains/staging.animalwrites.in/public_html'
ssh -i "$KEY" -p "$PORT" -o ConnectTimeout=20 "$HOST" bash -s <<REMOTE
cd ~/$SITE
wp eval '
do_action( "wp_enqueue_scripts" );
\$style = wp_styles()->get_data( "aw-breadcrumb-fix", "after" );
echo "inline style present: ", ( is_array(\$style) && \$style ? "yes" : "NO" ), "\n";
\$hub = get_page_by_path( "campaigns" );
foreach ( array( 23202 => "Diwali (Type 2)", 38079 => "Animal rights in India" ) as \$id => \$label ) {
  global \$post; \$post = get_post( \$id ); setup_postdata( \$post );
  \$html = rankweb_breadcrumbs_html();
  \$first = strpos( \$html, "rankweb-crumbs-home" ) !== false;
  \$hubhref = preg_match( "/<a href=\"([^\"]*)\">Campaign Hub<\/a>/", \$html, \$m ) ? \$m[1] : "(no Campaign Hub link)";
  \$expect = \$hub ? get_permalink( \$hub ) : "?";
  echo "  #", \$id, " ", \$label, ": home crumb ", ( \$first ? "ok" : "MISSING" ),
       " | Campaign Hub -> ", \$hubhref, ( \$hubhref === \$expect ? " ok" : " (expected " . \$expect . ")" ), "\n";
  wp_reset_postdata();
}
' 2>/dev/null
REMOTE
