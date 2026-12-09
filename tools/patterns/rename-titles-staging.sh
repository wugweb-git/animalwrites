#!/bin/sh
# rename-titles-staging.sh: change the "Title:" and optionally the "Categories:" header
# lines of theme block-pattern files. Slug, Inserter and Description are never touched,
# so existing inserted content keeps working.
# POSIX sh, no perl.
#
# Usage:
#   sh rename-titles-staging.sh check    <THEME_DIR> <NAMES_TSV>
#   sh rename-titles-staging.sh apply    <THEME_DIR> <NAMES_TSV>
#   sh rename-titles-staging.sh rollback <THEME_DIR> <STAMP>
#
# THEME_DIR  staging theme root (contains patterns/).
# NAMES_TSV  tab-separated: file<TAB>old_title<TAB>new_title[<TAB>old_categories<TAB>new_categories]
#            (header row skipped). file is relative to THEME_DIR, e.g. patterns/hero.php.
#            Categories are optional: a row with no last two columns, or with
#            new_categories equal to old_categories, leaves the Categories line alone.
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

# rewrite_header FILE KEY OLD NEW: replace " * KEY: OLD" with " * KEY: NEW" (first match only)
# prints the new content to stdout; exits 1 if the header line with OLD is not found
rewrite_header() {
  awk -v key="$2" -v old="$3" -v new="$4" '
    BEGIN { done = 0; prefix = " * " key ": "; n = length(prefix) }
    !done && index($0, prefix) == 1 {
      cur = substr($0, n + 1)
      if (cur == old) { print prefix new; done = 1; next }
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
  tail -n +2 "$NAMES" | while IFS="$TAB" read -r file old new oldc newc; do
    target="$THEME/$file"
    if [ ! -f "$target" ]; then echo "SKIP missing $file"; continue; fi
    tmp1=$(mktemp "${TMPDIR:-/tmp}/rename.XXXXXX") || die "mktemp failed"
    tmp2=$(mktemp "${TMPDIR:-/tmp}/rename.XXXXXX") || die "mktemp failed"
    if ! rewrite_header "$target" Title "$old" "$new" > "$tmp1" 2>/dev/null; then
      echo "SKIP $file: Title is not '$old' (changed since the audit)"
      rm -f "$tmp1" "$tmp2"; continue
    fi
    cats_note=""
    if [ -n "${newc:-}" ] && [ "$newc" != "$oldc" ]; then
      if rewrite_header "$tmp1" Categories "$oldc" "$newc" > "$tmp2" 2>/dev/null; then
        cats_note=" + categories '$oldc' -> '$newc'"
      else
        echo "SKIP $file: Categories is not '$oldc'"
        rm -f "$tmp1" "$tmp2"; continue
      fi
    else
      cp "$tmp1" "$tmp2"
    fi
    if [ "$MODE" = check ]; then
      echo "OK   $file: '$old' -> '$new'$cats_note"
    else
      flat=$(echo "$file" | sed 's#/#__#g')
      cp -p "$target" "$BK/$flat"
      cp "$tmp2" "$target"
      echo "DONE $file -> '$new'$cats_note (backup $BK/$flat)"
    fi
    rm -f "$tmp1" "$tmp2"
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
