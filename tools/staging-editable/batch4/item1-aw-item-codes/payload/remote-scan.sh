#!/usr/bin/env bash
# Read-only: runs payload scan60.php (uploaded beforehand to ~/aw-backups/readonly-scan/) on the same 60 items as the baseline.
D="$HOME/aw-backups/readonly-scan"
cd "$HOME/domains/staging.animalwrites.in/public_html" || exit 1
wp --skip-plugins=mailweb,updraftplus eval-file "$D/scan60.php" 2>/dev/null | tail -8
