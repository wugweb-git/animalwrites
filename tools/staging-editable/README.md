# Staging batch 2: make hard-coded copy editable

Checked on staging on 9 Dec 2026, read-only. Kit: `apply.sh` (dry run by default). Payload in `payload/`.

    SSH_TARGET=user@host SSH_PORT=port SSH_KEY=path bash apply.sh            # dry run
    SSH_TARGET=… SSH_PORT=… SSH_KEY=… bash apply.sh --apply                  # change staging (backup first)
    SSH_TARGET=… SSH_PORT=… SSH_KEY=… bash apply.sh --rollback ~/aw-backups/batch2-<ts>

## What batch 2 changes on staging (nothing applied yet)
1. **Footer, editable.** `parts/footer.html` now holds the footer's block markup inline (`payload/footer-part.html`), not `kits/footer` printing the pattern through PHP. Site Editor → Template parts → Footer then edits it. The text is now editable there; the look is unchanged except as noted below.
2. **Year, site layer.** `includes/footer-inline.php` (new) holds (a) the footer block's stylesheet, which must be enqueued because block styles load only when the block renders, and (b) a `render_block` filter that replaces "© 2026 Animal Writes" with the current year. One `require_once` line goes in `site.php`, directly after the `robots-tags.php` line. No mu-plugin.
3. **help-now hidden from the inserter.** `patterns/help-now.php` header: `Inserter: yes` → `Inserter: no`. The file stays registered (so nothing that names it breaks).

## Render check (done, read-only)
Old part and new part were both rendered with `do_blocks` on staging, nonces and id counters normalised, and diffed (script ran outside the web root; nothing on the site changed):
- Same markup except three differences:
  1. The `kits/footer` wrapper `<div class="kits-footer wp-block-kits-footer">` is gone. The footer group now carries `kits-footer`, which keeps the `width:100%` rule.
  2. The logo `src` is host-relative (`/wp-content/themes/kits-by-wugweb/wordmark-light.svg`); the old one was an absolute `http://` URL to the same file.
  3. Class order differs.
- A browser screenshot before and after is still needed to confirm the look; the render diff can't show CSS.

## Corrections to batch 1 notes
- **Helplines are in the footer pattern.** The current staging `footer-blocks` pattern has 112, 1962 and 0129-2555700 in a Helplines list. My batch-1 note said otherwise; I had read an older copy.
- **Footer template-part rows:** none in the database (the query returned no rows). Only `newsletter` (ID 35233) has a row.
- **Front page** renders page 57's content (`wp:post-content`), and page 57 references wp_block 12750 (`need-help-now`) directly.

## help-now: retirement candidate
- wp_block 12750 is the source of truth: identical markup to the theme pattern `animal-writes/help-now` after decoding.
- After batch 2 the theme pattern is hidden from the inserter and used by no render path. Candidate to delete via PR, after the owner confirms.

## Banners (no change; list for the owner)
Files that exist on staging, with the dates and numbers in them and where they are used:

| File (slug) | Dates / numbers in it | Used where |
|---|---|---|
| `patterns/banner.php` (`kits-by-wugweb/banner`) | none | generic image banner; no page or post uses the slug (checked) |
| `patterns/rabies-card.php` (`animal-writes/rabies-card`) | "70% 70%" (image position); image `2026/11/` | page 57 (Home) content; the registry lists it as a Home card |
| `patterns/aw-lab.php` (`animal-writes/aw-lab`) | none in the file | `includes/home.php` renders its own "aw-lab-card" markup (line 168–176); pattern not used in content |
| `patterns/campaign-lab-rules-2026.php` (`animal-writes/campaign-lab-rules-2026`) | "5 Nov 2026" (objection close), "16 Oct 2026", "58%/42%", "6 Oct 2026", "2022/2023", campaign 13848 copy dated 18 Nov 2026 | a copy of the campaign page; no DB content uses the slug |
| `patterns/volunteer-banner.php` (`animal-writes/volunteer-banner`) | "12 Oct 2026" (in the description); image `2026/10/` | wp_block 12749 (`volunteer-banner`) |
| `patterns/aw-sc.php` (`animal-writes/aw-sc`) | none in the file | `includes/home.php` renders the Supreme Court card in PHP: lines 255–259 hold **"SMWP (C) 5/2025"** and **"first reports due 17 Nov 2026"**; the `aw-sc` slug also matches posts 19048, 13842, 29272 by text (not checked further) |

Notes:
- The five names in the brief that are not files: `banner-supreme-court`, `banner-lab-rules`, `banner-diwali`, `banner-community-dogs`, `banner-rabies`. The real Supreme Court card is `aw-sc.php`; there is no Diwali or community-dogs file.
- `includes/home.php` holds dated copy in PHP (the Supreme Court dates above). Those dates are the first thing to move into data if the owner wants them editable.
- Decision for the owner: which of these are dated. No wp_block conversion until then.

## Owner notes
- Option values are not read by this kit. The key options (`aw_ai_*`, `*_key`, `*_token`, `*secret*`) are never selected; only option names are listed when needed.
- The staging theme has changed since `docs/staging-live/`; the payload here is built from the current staging files.
