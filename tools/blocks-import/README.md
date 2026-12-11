# Import staging wp_blocks (shipped data only)

Content, not code. These rows are `wp_block` posts (synced patterns) copied from staging.

## What ships (manifest.json, ship: true)
- Already on prod (read 11 Dec 2026, published, IDs 39396 and 39397), but their content differs from the repo files: `aw-home-content`, `aw-side-default-card`.
- Already on prod with the same content as the repo files (md5 match, 11 Dec 2026): `news-list`, `resources-list`, `library-list`, `campaigns-list`, `directory-list`.

## What does not ship
- Same on prod as staging (skipped, reported "same"): opportunities-list, press-list, volunteer-banner, campaign-event-date-strip, event-date-strip.
- `need-help-now` (ID 12750): held by the owner. Live prod holds 6,908 bytes (publish), not a 54-byte pattern reference. Set `"ship": true` and add the file to ship it.
- Scratch blocks (test, xff, zd, ...): not shipped. Nothing is deleted on either side. Trashed 12751-12753 untouched.

## How the rows are written
- Lookup is by slug (`post_name`). Slugs are kept stable because PHP looks blocks up by slug.
- Staging host is replaced with this site's home URL.
- Each staging image is resolved to a local attachment by directory and file stem. Size variants resolve to the original file. Fails if zero or several match, or if the file is missing on this site. Never guesses.
- An existing block is updated only if its live content still matches the prod md5 in the manifest. Otherwise the import stops for that block and asks for a re-audit.
- Blocks that were created are rolled back to draft, never deleted.

## Dependencies
WordPress core only. Does not use Kits Core, the theme, or any registry. Works with Kits Core present or absent.
The PHP that looks these blocks up (`aw_block_template`) is not in this PR. It comes with the Boy 3 PR. Until then the blocks are inert on prod.

## Run
```bash
AW_SSH_HOST=<user@host> AW_SSH_PORT=<port> AW_SITE_DIR=<wp root> bash tools/blocks-import/apply-blocks-import.sh            # dry run
AW_SSH_HOST=... AW_SITE_DIR=... APPLY=1 bash tools/blocks-import/apply-blocks-import.sh                                       # apply
AW_SSH_HOST=... AW_SITE_DIR=... ROLLBACK=<backup-path-under-aw-backups> bash tools/blocks-import/apply-blocks-import.sh      # rollback
```
Backups go to `~/aw-backups/blocks-import-<stamp>/` on the server, outside the web root.

## Status
- Dry run on staging: not run from this worktree (needs a write to the server to unpack the kit; staging test is run by the owner or the audit session).
- Prod: not touched.
