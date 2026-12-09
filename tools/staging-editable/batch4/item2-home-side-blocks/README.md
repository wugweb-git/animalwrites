# Batch 4, item 2: Home content and sidebar default card as synced patterns (staging only)

Makes two PHP-printed blocks editable without changing what they print.

| Function | File | Block slug (wp_block) | Dynamic parts kept in PHP |
|---|---|---|---|
| `aw_block_home_content()` | `includes/home.php` | `aw-home-content` | the listing count prefix, the wide photo (`{{IMG}}`, `{{TRUST_PREFIX}}`) |
| `aw_side_default_card()` | `includes/campaign-tools.php` | `aw-side-default-card` | the photo (`{{IMG}}`) and the `/help/` link (`{{HELP_URL}}`) |

How it works: `aw_block_template( $slug )` (new, in `home.php`) returns the published block's markup, or `''` when the block is missing or not published. Each function uses the block when it returns markup, filling its tokens; otherwise it prints today's markup unchanged. Any missing photo also falls back to today's markup.

## Checks (done before handing over)

- Payload reviewed: `payload-sha256.txt` (new `home.php` `67cd37e5…`, new `campaign-tools.php` `80540d7d…`). Staging state expected before apply: `home.php` `767de1dd…`, `campaign-tools.php` `b5d82820…` (`payload/expected-before.sha256`).
- `php -l` clean on both payload files.
- Read-only dry run on staging: both files match the reviewed state, no existing `wp_block` with these slugs, no other definition of `aw_block_template`, the round trip (stored block markup through `do_blocks`, tokens filled) is byte-identical to today's output: Home 1,585 bytes, sidebar 1,323 bytes.

## Render diff

Before (captured on staging, `payload/home-before.html`, `payload/side-before.html`) and the block round trip are the same bytes. The apply run writes `home-after.html` and `side-after.html` into its backup directory and prints `RENDER_OK` only when both are identical.

## Apply, rollback

```bash
bash apply.sh                              # dry run (read-only)
bash apply.sh --apply                      # creates two wp_blocks (publish), backs up, swaps PHP, render check; self-restores on failure
bash apply.sh --rollback aw-backups/batch4-item2-<ts>   # restores PHP, sets both blocks to draft (nothing deleted)
```

Server backups go to `~/aw-backups/batch4-item2-<ts>` (outside the web root). `--apply` refuses if either block slug already exists, or if the PHP no longer matches the reviewed state.

## Known limits (for the owner)

- The blocks hold today's markup as a **Custom HTML block** (`wp:html`), so the text can be edited in the block editor's code view, not in the visual editor. Turning it into native paragraph/heading blocks would change the markup and needs its own review.
- The Home block's listing count is still computed in PHP (it is not editable), by design.
