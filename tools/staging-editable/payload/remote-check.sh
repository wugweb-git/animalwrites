#!/usr/bin/env bash
# Read-only checks on staging. Runs on the server (stdin of ssh bash -s).
cd "$HOME/domains/staging.animalwrites.in/public_html" || exit 1
T="wp-content/themes/kits-by-wugweb"
echo "   DB wp_template_part rows named footer: $(wp --skip-plugins=mailweb,updraftplus --skip-themes db query "SELECT COUNT(*) FROM wp_posts WHERE post_type='wp_template_part' AND post_name='footer'" 2>/dev/null | tail -1)"
echo "   site.php robots-tags anchor lines: $(grep -c "robots-tags.php';" "$T/site.php")"
echo "   site.php footer-inline already: $(grep -c 'footer-inline.php' "$T/site.php")"
echo "   help-now Inserter lines: yes=$(grep -c '^ \* Inserter: yes' "$T/patterns/help-now.php") no=$(grep -c '^ \* Inserter: no' "$T/patterns/help-now.php")"
