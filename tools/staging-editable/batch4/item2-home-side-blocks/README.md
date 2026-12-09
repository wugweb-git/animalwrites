# Batch 4, item 2: Home content and sidebar default card as native blocks (staging only)

Supersedes the Custom HTML version (commit 3656eb92). The two cards are now core blocks, so their text, links and photos are
editable in the block editor, saved as synced patterns `aw-home-content` and `aw-side-default-card`.

## What changes

- `includes/native-blocks.php` (new): four render filters, each acting only on blocks with its marker class, so nothing else on the site changes.
  - `core/button` with `aw-native`: the other classes move from the wrapper div onto the `<a>`; no CSS.
  - `core/list-item` with `aw-ico--<name>`: the icon spans are added before the text.
  - `core/image` with `aw-unwrap`: the `<figure>` goes, the other classes go on the `<img>`.
  - `core/group` with `metadata.ariaLabel`: sets `aria-label` (core does not render it itself).
- `site.php`: one anchored require after the `footer-inline.php` line.
- `home.php`, `campaign-tools.php`: the block branch; the old markup stays as the fallback when the block is missing.

## Dynamic slots (PHP)

- Home: the listing count in front of the trust line.
- Sidebar: the `/help/` link, made absolute with this site's host (`home_url`).

## Known differences (reported by the compare)

- Home: the `<p class="aw-content-actions">` is a `<div>` (core buttons wrapper).
- Home: the `aria-labelledby` on the section is replaced by `aria-label` (same text).
- Both: core adds `wp-block-*` and `is-layout-*` classes; paragraphs gain `wp-block-paragraph`.
- Sidebar: the `attachment-medium_large size-medium_large` classes WordPress puts on the old `<img>` are not on the native image.
- The photos' `src` is stored in the block with the staging host. Production needs the URL search-replace used by the sync.

## Checks

- Dry run (read-only): both files match the reviewed state; no existing content uses the marker classes; text (whitespace removed) and hrefs identical on both cards; no old theme class missing. The compare prints `COMPARE_OK`.
- Apply runs the real functions and the same compare; it restores everything on failure.

## Apply and rollback

```bash
bash apply.sh                              # dry run (read-only)
bash apply.sh --apply                      # blocks, files, compare; restores on failure
bash apply.sh --rollback aw-backups/batch4-item2-<ts>   # restore files, remove the filter, blocks to draft
```
