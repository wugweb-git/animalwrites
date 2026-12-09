#!/bin/sh
# rename-titles-staging.sh: change the "Title:" header line of theme block-pattern files.
# Only the Title line changes. Slug, Categories, Inserter and Description are untouched,
# so no pattern is renamed in a way that breaks existing inserted content.
# POSIX sh, no perl.
#
# Usage:
#   sh rename-titles-staging.sh check    <THEME_DIR> <NAMES_TSV>
#   sh rename-titles-staging.sh apply    <THEME_DIR> <NAMES_TSV>
#   sh rename-titles-staging.sh rollback <THEME_DIR> <STAMP>
#
# THEME_DIR  staging theme root (contains patterns/).
# NAMES_TSV  tab-separated: file<TAB>old_title<TAB>new_title (header row skipped).
#            file is relative to THEME_DIR, e.g. patterns/hero.php.
# Backups go to $HOME/aw-pattern-names-<STAMP>/ (outside the web root).
# Apply refuses a row whose current Title differs from old_title, so a file that
# changed since the audit is left alone and reported.

set -eu

MODE=${1:-}
THEME=${2:-}
ARG3=${3:-}

die() { echo "ERROR: $*" >&2; exit 1; }

[ -n "$MODE" ] && [ -n "$THEME" ] || die "usage: $0 check|apply <THEME_DIR> <NAMES_TSV> | rollback <THEME_DIR> <STAMP>"
[ -d "$THEME/patterns" ] || die "no patterns/ under $THEME"

TAB=$(printf '\t')

# rewrite the Title line of $1 from $2 to $3; prints the new content to stdout; returns 1 if old title not found
rewrite_title() {
  awk -v old="$2" -v new="$3" '
    BEGIN { done = 0; bad = 0 }
    !done && /^ \* Title: / {
      cur = substr($0, 11)
      if (cur == old) { print " * Title: " new; done = 1; next }
      bad = 1
    }
    { print }
    END { if (!done) exit 1 }
  ' "$1"
}

case "$MODE" in
check|apply)
  NAMES=$ARG3
  [ -n "$NAMES" ] && [ -f "$NAMES" ] || die "names TSV required"
  if [ "$MODE" = apply ]; then
    STAMP=$(date +%Y%m%d-%H%M%S)
    BK="$HOME/aw-pattern-names-$STAMP"
    case "$BK" in "$THEME"|"$THEME"/*) die "backup dir inside the theme; refusing" ;; esac
    mkdir -p "$BK" || die "cannot create $BK"
  fi
  ok=0; skip=0; n=0
  tail -n +2 "$NAMES" | while IFS="$TAB" read -r file old new; do
    n=$((n + 1))
    target="$THEME/$file"
    if [ ! -f "$target" ]; then echo "SKIP missing $file"; continue; fi
    if ! tmp=$(mktemp "${TMPDIR:-/tmp}/rename.XXXXXX" 2>/dev/null); then die "mktemp failed"; fi
    if rewrite_title "$target" "$old" "$new" > "$tmp" 2>/dev/null; then
      if [ "$MODE" = check ]; then
        echo "OK   $file: '$old' -> '$new'"
      else
        flat=$(echo "$file" | sed 's#/#__#g')
        cp -p "$target" "$BK/$flat"
        cp "$tmp" "$target"
        echo "DONE $file -> '$new' (backup $BK/$flat)"
      fi
    else
      echo "SKIP $file: Title is not '$old' (changed since the audit)"
    fi
    rm -f "$tmp"
  done
  if [ "$MODE" = apply ]; then
    echo "applied. backups: $BK"
    echo "rollback: sh $0 rollback $THEME $STAMP"
  fi
  ;;

rollback)
  STAMP=$ARG3
  [ -n "$STAMP" ] || die "usage: $0 rollback <THEME_DIR> <STAMP>"
  BK="$HOME/aw-pattern-names-$STAMP"
  [ -d "$BK" ] || die "no backup directory $BK"
  for b in "$BK"/*; do
    [ -f "$b" ] || continue
    name=$(basename "$b")
    rel=$(echo "$name" | sed 's#__#/#g')
    cp -p "$b" "$THEME/$rel"
    echo "restored $rel"
  done
  echo "rolled back from $BK"
  ;;

*) die "unknown mode: $MODE" ;;
esac
