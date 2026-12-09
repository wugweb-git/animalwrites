# Staging batch 1: make hard-coded copy editable (plan and findings)

Read-only findings checked on staging on 9 Dec 2026. Apply kit: `apply.sh` (dry run by default).
Run: `SSH_TARGET=… SSH_PORT=… SSH_KEY=… bash tools/staging-editable/apply.sh` (dry run); add `--apply` to change staging; `--rollback <backup-dir>` to undo.

## 1. Footer: what is editable today
- `parts/footer.html` is a template part with two blocks: `advads/gblock` (ad slot) and `kits/footer`.
- The footer text is NOT in the template part. `blocks/footer/render.php` loads the theme pattern `kits-by-wugweb/footer-blocks` through PHP and prints its block markup. Site Editor cannot edit that text.
- No `wp_template_part` row overrides `footer` in the database (checked). Only `newsletter` has a row (ID 35233).
- PHP prints only the logo URL (`get_theme_file_uri`) inside the pattern. No footer text is PHP-printed.
- **Correction to the brief:** the helplines 112 and 1962 are not in the footer. They are in `blocks/help/render.php` (the Help block, used by help-now). The footer has only a "Find helplines near you" link.
- Fix needed for editability: the footer's text and links move into a synced pattern (wp_block) or into `wp_navigation` (links), so editors change them in Patterns or Navigation. Not done in batch 1.

## 2. Copyright year: least-code option
- Chosen: one must-use file, `wp-content/mu-plugins/aw-footer-year.php`, with a `render_block` filter that replaces "© 2026 Animal Writes" with the current year (`wp_date('Y')`). ~12 lines, no theme edit, rollback = delete the file.
- Rejected: `<?php echo date() ?>` in the pattern. Patterns run PHP once at registration, so the year would freeze.
- Rejected: a core block. Core has no "current year" block.
- Note: the filter matches the typed string. If the footer text is later moved to a synced pattern, the filter still works on the rendered HTML.

## 3. Dated campaign banners: the named files do not exist on staging
- Named but not found on staging: `banner-supreme-court`, `banner-lab-rules`, `banner-diwali`, `banner-community-dogs`, `banner-rabies`.
- Files that do exist (`wp-content/themes/kits-by-wugweb/patterns/`): `banner.php`, `rabies-card.php`, `aw-lab.php`, `campaign-lab-rules-2026.php`, `volunteer-banner.php`. The Supreme Court card is `aw-sc.php` (used by `aw-pair`). No Diwali or community-dogs file exists.
- Usage (DB and theme): no database content references the banner slugs. The theme references `banner-*` nowhere. Banner usage in the theme: `templates/single-profile.html` mentions "banner" (profile banner, not these files).
- Proposal (not applied): for each file that is a dated campaign banner, create a wp_block from its current markup, keep the theme pattern as the seed, and point users to the wp_block. Needs the owner to confirm which banners are dated. Batch 1 makes no change here.

## 4. help-now vs wp_block 12750: now one live source, one leftover
- wp_block 12750 (`need-help-now`) now holds the full Help markup (6,801 bytes after decoding). Boy 1 expanded it.
- Theme pattern `patterns/help-now.php` (slug `animal-writes/help-now`) decodes to the same markup. I compared them after normalising whitespace and escaping: identical.
- Which one renders: staging `templates/front-page.html` now renders `wp:post-content`, so the home page shows page 57's content, and page 57 references wp_block 12750 (`"ref":12750`). Page 28162 (Help an animal now) also references 12750.
- No render path uses the theme pattern any more: no `wp:pattern` reference to `animal-writes/help-now` in staging templates. It remains registered (inserter, slug). `config.php:42` and `includes/home.php:29` refer to the section by its anchor only.
- Recommendation: keep 12750 as the source of truth. Remove the theme pattern's inserter entry (or keep it as a seed and say so in the file). Deleting the theme file is a code change, so it goes through a PR, not batch 1.

## Notes for the owner
- The live copy I extracted earlier (`docs/staging-live/`) is out of date: staging's `front-page.html` has changed to `wp:post-content`. Earlier front-page findings in the inventory doc are stale for that reason.
- Option values are not read in this kit. Keys (`aw_ai_*`, `*_key`, `*_token`, `*secret*`) are never selected.
