# Home option A (staging only)

Owner decision: "anything on page editor be editable either on page itself or in the patterns". Page 57: "Replace it".

## What changes
- `templates/front-page.html`: header part, `main` holding `core/post-content`, newsletter part, footer part. Nothing else hard-coded.
- Page 57 `post_content`: every current Home section, same order, as blocks. Static sections are expanded markup. The Home link group (Opportunities, Media & PR, ...) is taken from `docs/staging-findability/after/content/57.html` and sits under the hero.
- `wp_block` 12750 ("Need help now"): expanded from a one-line theme pattern reference to its real markup. It is also used by the Help page (28162), so its look is unchanged there.

## Steps (run from the repo root)
```bash
bash docs/staging-home-optA/apply-home-optA.sh                  # dry run: preflight only
APPLY=1 bash docs/staging-home-optA/apply-home-optA.sh          # apply, then render check
ROLLBACK=home-optA-<stamp> bash docs/staging-home-optA/apply-home-optA.sh
```
Backups live in `~/aw-backups/home-optA-<stamp>/`, outside `public_html`.

## Verification
- The dry run (done): preflight passed on staging. Template, page 57, and 12750 match the kit. No DB copy of the front-page template. Pre-change render hash recorded.
- The apply step prints PRE and POST render hashes of the Home main content. A mismatch exits 2; roll back.
- Still to do after apply: Chrome check at 375 px and desktop, signed in, comparing the front page with the before screenshots. Heading levels: one h1.

## Not in this kit
- Page 57 was not made the source for the menu. The findability menu and customTemplates are separate.
- No prod changes.
