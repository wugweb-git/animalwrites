#!/bin/sh
# press-template-fix.sh: put the press item page on staging. STAGING ONLY. Changes two files and nothing else:
#   1. templates/single-aw_press.html  (whole file from the repo: outlet, date and format, Read-the-coverage button, campaign)
#   2. content/bindings.php            (ANCHORED insert of the four press_* cases and their four type-map lines only;
#                                       the repo file is never copied over staging's)
# Staging is FLAT: repo assets/site/X is staging X.
#
# Usage:
#   sh press-template-fix.sh apply    <wp-root> <repo-theme-dir>   (repo-theme-dir = themes/kits-by-wugweb of a checkout)
#   sh press-template-fix.sh check    <wp-root>
#   sh press-template-fix.sh rollback <wp-root>
#
# Safety: refuses unless the site is staging; refuses a second apply (marker in $HOME); refuses if the database holds a
# site-editor copy of the template; refuses if the press keys are already in bindings.php; every anchor must occur exactly
# once; the patched bindings.php must pass php -l before it replaces the live file; backups go to
# $HOME/aw-press-template-<stamp>/ (outside public_html); any failure restores both files; no .php is written to the web root.
set -eu

MODE=${1:-}
WP=${2:-}
REPO_THEME=${3:-}
die() { printf 'ERROR: %s\n' "$*" >&2; exit 1; }
[ -n "$MODE" ] && [ -n "$WP" ] || die "usage: press-template-fix.sh apply|check|rollback <wp-root> [repo-theme-dir]"
[ -d "$WP/wp-content/themes/kits-by-wugweb" ] || die "not a WordPress root with kits-by-wugweb: $WP"
case "$WP" in *public_html*) ;; *) die "expected the web root (public_html) as <wp-root>: $WP" ;; esac
WPC="wp --path=$WP"
THEME="$WP/wp-content/themes/kits-by-wugweb"
TPL="$THEME/templates/single-aw_press.html"
BIND="$THEME/content/bindings.php"
STATE="$HOME/aw-press-template-applied"

home=$($WPC option get home 2>/dev/null || echo none)
case "$home" in https://staging.animalwrites.in*) ;; *) die "not staging (home=$home). Stop." ;; esac

PFX=$($WPC eval 'global $wpdb; echo $wpdb->prefix;' 2>/dev/null | tail -1)

# Restore both files from a backup folder (used by rollback and by every failure after the first change).
restore_from() {
  cp -p "$1/single-aw_press.html.before" "$TPL"
  cp -p "$1/bindings.php.before" "$BIND"
}

case "$MODE" in
apply)
  [ ! -e "$STATE" ] || die "already applied (marker $STATE). Run rollback first."
  [ -f "$REPO_THEME/templates/single-aw_press.html" ] || die "repo template not found under $REPO_THEME/templates"
  [ -f "$REPO_THEME/assets/site/content/bindings.php" ] || die "repo bindings not found under $REPO_THEME/assets/site/content"
  [ -f "$TPL" ] || die "staging template not found: $TPL"
  [ -f "$BIND" ] || die "staging bindings not found: $BIND"
  # A site-editor copy in the database overrides the file; stop rather than change a file nobody will see.
  n=$($WPC db query "SELECT COUNT(*) FROM ${PFX}posts WHERE post_type='wp_template' AND post_name LIKE '%single-aw_press%'" 2>/dev/null | tail -1)
  [ "${n:-0}" = "0" ] || die "a database copy of single-aw_press exists ($n); the file would be overridden. Stop."
  [ "$(grep -cF "'press_url'" "$BIND")" = "0" ] || die "staging bindings.php already has press_url; nothing to insert. Stop."

  STAMP=$(date +%Y%m%d-%H%M%S)
  BK="$HOME/aw-press-template-$STAMP"
  case "$BK" in *public_html*) die "backup path is under the web root: $BK" ;; esac
  mkdir -p "$BK" && chmod 700 "$BK"
  cp -p "$TPL" "$BK/single-aw_press.html.before"
  cp -p "$BIND" "$BK/bindings.php.before"
  printf '%s\n' "$BK" > "$BK/BACKUP_DIR"

  # Read-only record: the live file against the repo copy. Only the anchored insert below is applied.
  diff -u "$REPO_THEME/assets/site/content/bindings.php" "$BIND" > "$BK/bindings.live-vs-repo.diff" || true
  echo "live vs repo bindings diff lines: $(wc -l < "$BK/bindings.live-vs-repo.diff" | tr -d ' ') (kept in $BK)"

  # Anchors: each must occur exactly once in the live file, or nothing is changed.
  for a in "case 'file_url':" "'file_url'          => 'url',"; do
    c=$(grep -cF -- "$a" "$BIND" || true)
    [ "$c" = "1" ] || die "anchor found $c times (want 1) in live bindings.php: $a"
  done

  cat > "$BK/cases.txt" <<'CASES'
		case 'press_url': // The coverage's own address (an article, post or video elsewhere): the Read button goes here.
			return $m( 'aw_press_url' );
		case 'press_outlet': // Who published it: the publisher, else the account handle.
			return $m( 'aw_press_publisher' ) ? $m( 'aw_press_publisher' ) : $m( 'aw_press_account' );
		case 'press_meta': // Date and format, e.g. "12 Oct 2026, Podcast".
			$format = $m( 'aw_press_format' );
			$label  = defined( 'AW_PRESS_FORMATS' ) && isset( AW_PRESS_FORMATS[ $format ] ) ? AW_PRESS_FORMATS[ $format ] : '';
			$date   = function_exists( 'aw_format_date' ) ? aw_format_date( $m( 'aw_press_date' ) ) : $m( 'aw_press_date' );
			return trim( implode( ', ', array_filter( array( $date, $label ) ) ) );
		case 'press_read_label': // "Read the coverage at <outlet>".
			$outlet = $m( 'aw_press_publisher' ) ? $m( 'aw_press_publisher' ) : $m( 'aw_press_account' );
			return $outlet ? sprintf( /* translators: %s: outlet name. */ __( 'Read the coverage at %s', 'kits-by-wugweb' ), $outlet ) : __( 'Read the coverage', 'kits-by-wugweb' );
CASES
  cat > "$BK/types.txt" <<'TYPES'
			'press_url'         => 'url',
			'press_outlet'      => 'text',
			'press_meta'        => 'text',
			'press_read_label'  => 'text',
TYPES

  # Build the patched file in the backup folder; the live file is replaced only after php -l passes.
  awk -v cf="$BK/cases.txt" -v tf="$BK/types.txt" -v ca="case 'file_url':" -v ta="'file_url'          => 'url'," '
    index($0, ca) && !c { while ((getline l < cf) > 0) print l; c=1 }
    { print }
    index($0, ta) && !t { while ((getline l < tf) > 0) print l; t=1 }
  ' "$BIND" > "$BK/bindings.patched.php"
  php -l "$BK/bindings.patched.php" >/dev/null 2>&1 || die "patched bindings fail php -l; live file untouched ($BK)"
  [ "$(grep -cF "'press_url'" "$BK/bindings.patched.php")" = "2" ] || die "patch did not insert exactly as planned; live file untouched"
  cp "$BK/bindings.patched.php" "$BIND.new" && mv "$BIND.new" "$BIND"

  # Template: whole file from the repo, checked before it is kept.
  cp "$REPO_THEME/templates/single-aw_press.html" "$TPL.new" && mv "$TPL.new" "$TPL"
  if grep -q '^/div>' "$TPL" || grep -q '^[^<]*/div>' "$TPL"; then
    restore_from "$BK"; die "stray /div> text in the new template; restored both files"
  fi
  opens=$(grep -o '<!-- wp:group' "$TPL" | wc -l | tr -d ' ')
  closes=$(grep -o '<!-- /wp:group -->' "$TPL" | wc -l | tr -d ' ')
  if [ "$opens" != "$closes" ]; then restore_from "$BK"; die "group blocks unbalanced ($opens/$closes); restored both files"; fi

  # Check the live bindings load: the press keys must be in the registry, or roll back.
  # Registry check: the whole output is kept (not only the last line, and stderr is not hidden), so a failure can be read.
  $WPC eval 'echo "PRESS_REGISTRY:" . implode( ",", array_keys( apply_filters( "kits_post_fields", array() ) ) ) . "\n";' > "$BK/registry-check.txt" 2>&1 || true
  if ! grep -q 'PRESS_REGISTRY:.*press_url' "$BK/registry-check.txt"; then
    restore_from "$BK"; $WPC cache flush >/dev/null 2>&1 || true
    die "press keys not in the binding registry after the change; restored both files. Raw output: $BK/registry-check.txt"
  fi

  $WPC cache flush >/dev/null 2>&1 || true
  printf '%s\n' "$BK" > "$STATE"
  echo "APPLIED. Backup (outside the web root): $BK"
  echo "Next: sh press-template-fix.sh check $WP"
  ;;

check)
  [ -f "$STATE" ] || die "not applied (no marker). Nothing to check."
  echo "== template on disk"
  grep -c 'kits/post-field' "$TPL" | sed 's/^/post-field bindings: /'
  grep -c 'press_read_label' "$TPL" | sed 's/^/Read button binding: /'
  grep -c "^/div>" "$TPL" | sed 's/^/stray /div> lines (want 0): /'
  echo "== bindings on disk"
  grep -c "'press_url'" "$BIND" | sed 's/^/press_url mentions (want 2): /'
  echo "== press keys in the binding registry"
  $WPC eval 'echo implode( ", ", array_keys( apply_filters( "kits_post_fields", array() ) ) ), "\n";' 2>/dev/null | tr ',' '\n' | grep press_ || echo "press keys not in the binding registry"
  echo "== HTTP (staging is login-gated: set AW_COOKIE to a signed-in cookie file)"
  if [ -n "${AW_COOKIE:-}" ]; then
    curl -s -b "$AW_COOKIE" https://staging.animalwrites.in/press/ | grep -c 'Read the coverage' | sed 's/^/Read-the-coverage on \/press\/ (want >0 when an item is open): /'
  else
    echo "skipped: no AW_COOKIE. Open one press item while signed in and check the outlet, date, format, button and campaign link."
  fi
  ;;

rollback)
  [ -f "$STATE" ] || die "not applied (no marker). Nothing to roll back."
  BK=$(cat "$STATE")
  restore_from "$BK"
  $WPC cache flush >/dev/null 2>&1 || true
  rm -f "${STATE:?}"
  echo "ROLLED BACK the template and bindings from $BK"
  ;;

*) die "unknown mode: $MODE (apply|check|rollback)" ;;
esac
