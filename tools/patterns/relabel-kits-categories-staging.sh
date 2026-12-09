#!/bin/sh
# Relabel the theme's Kits pattern categories to plain English. Slugs are kept, so every
# pattern header that names them still resolves. Edits only <THEME_DIR>/inc/blocks.php.
#
# Usage:
#   sh relabel-kits-categories-staging.sh check|apply <THEME_DIR>
#   sh relabel-kits-categories-staging.sh rollback <THEME_DIR> <STAMP>
#
# Anchors: each register line must appear at most once. The components and lists lines
# must both appear; the pages line is optional (staging has it, the repo copy does not).
# Any other count refuses the run. Backup goes to $HOME/aw-kits-labels-<STAMP>/, outside
# the theme. The edited file is linted with php -l; a failed lint restores the backup.
set -eu

MODE=${1:-}
THEME=${2:-}
STAMP=${3:-}
die() { echo "ERROR: $*" >&2; exit 1; }
[ -n "$MODE" ] && [ -n "$THEME" ] || die "usage: $0 check|apply <THEME_DIR> | rollback <THEME_DIR> <STAMP>"
THEME=${THEME%/}
F="$THEME/inc/blocks.php"

if [ "$MODE" = rollback ]; then
  [ -n "$STAMP" ] || die "rollback needs <STAMP>"
  BK="$HOME/aw-kits-labels-$STAMP"
  [ -f "$BK/blocks.php" ] || die "no backup at $BK/blocks.php"
  cp "$BK/blocks.php" "$F"
  echo "rolled back $F from $BK"
  exit 0
fi

[ "$MODE" = check ] || [ "$MODE" = apply ] || die "mode must be check, apply or rollback"
[ -f "$F" ] || die "missing $F"
command -v php >/dev/null 2>&1 || die "php not found; cannot lint"

PF=$(mktemp "${TMPDIR:-/tmp}/kits-pairs.XXXXXX")
TMP=$(mktemp "${TMPDIR:-/tmp}/kits-labels.XXXXXX")
trap 'rm -f "$PF" "$TMP" "$TMP.new"' EXIT
cat > "$PF" <<'PAIRS'
register_block_pattern_category( 'kits-components', array( 'label' => __( 'Kits: Components', 'kits-by-wugweb' ) ) );|register_block_pattern_category( 'kits-components', array( 'label' => __( 'Building blocks', 'kits-by-wugweb' ) ) );
register_block_pattern_category( 'kits-lists', array( 'label' => __( 'Kits: Lists', 'kits-by-wugweb' ) ) );|register_block_pattern_category( 'kits-lists', array( 'label' => __( 'Lists', 'kits-by-wugweb' ) ) );
register_block_pattern_category( 'kits-pages', array( 'label' => __( 'Kits: Pages', 'kits-by-wugweb' ) ) );|register_block_pattern_category( 'kits-pages', array( 'label' => __( 'Starter pages', 'kits-by-wugweb' ) ) );
PAIRS

# Pass 1: anchor check, in the parent shell.
hits=0
while IFS='|' read -r OLD NEW; do
  n=$(awk -v o="$OLD" 'index($0, o) { c++ } END { print c + 0 }' "$F")
  case "$n" in
    0) echo "absent: $OLD" | cut -c1-90 ;;
    1) hits=$((hits + 1)); echo "found:  $OLD" | cut -c1-90 ;;
    *) die "anchor appears $n times in $F: $OLD" ;;
  esac
done < "$PF"
[ "$hits" -ge 2 ] || die "need the components and lists lines; found $hits"
# The components and lists lines are required; the pages line is optional.
grep -q "'kits-components', array( 'label' => __( 'Kits: Components'" "$F" || die "components line not found"
grep -q "'kits-lists', array( 'label' => __( 'Kits: Lists'" "$F" || die "lists line not found"

if [ "$MODE" = check ]; then
  echo "OK   $F: $hits line(s) to relabel (no changes made)"
  exit 0
fi

BK="$HOME/aw-kits-labels-$(date +%Y%m%d-%H%M%S)"
case "$BK/" in "$THEME"/*) die "backup dir is inside the theme";; esac
mkdir -p "$BK"
cp -p "$F" "$BK/blocks.php"

# Pass 2: replace each anchored line in a temp copy, then lint and install.
cp "$F" "$TMP"
while IFS='|' read -r OLD NEW; do
  awk -v o="$OLD" -v n="$NEW" '{ i = index($0, o); if (i) $0 = substr($0, 1, i - 1) n substr($0, i + length(o)); print }' "$TMP" > "$TMP.new"
  mv "$TMP.new" "$TMP"
done < "$PF"
cp "$TMP" "$F"
if ! php -l "$F" >/dev/null 2>&1; then
  cp "$BK/blocks.php" "$F"
  die "php -l failed; restored $F from $BK"
fi
echo "DONE $F relabelled ($hits line(s)); backup $BK/blocks.php"
echo "rollback: sh $0 rollback $THEME ${BK#$HOME/aw-kits-labels-}"
