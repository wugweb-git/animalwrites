# kits_media_type: what it is on prod, and what registering it on staging tests (9 Dec 2026)

**Owner's instruction:** register it on staging as an SCF taxonomy, using prod's definition, copy prod's terms, and write a short note so the owner can test the use case. Staging only.

## On prod

- **Definition** (from `docs/staging-live/acf-export-prod/acf-taxonomy-kits_media_type.json`, read-only export): attaches to **`attachment`** (the Media Library), not to posts. Admin only: `show_ui` on, `public` off, `show_in_rest` off, no permalinks. Its description: "The kind of file, from its extension: image, vector, icon, video, audio, document, archive. Admin only: never shown on the site." Hierarchical: no. Default term: none.
- **Use:** 84 objects, in the taxonomy audit's count: Image 83, Icon 1 (`docs/taxonomy-audit-2026-12-09.md`, problem 6). The audit found no code that reads it, and it duplicates the attachment MIME type. It is prod's leftover: the repo does not register it.
- **Retire question (owner decision):** the audit proposes unregistering it on prod. Owner's answer this time is to test it on staging first, so **nothing changes on prod**.

## What registering it on staging does

- SCF's taxonomy definition is created on staging from prod's JSON, so SCF owns the taxonomy there. The taxonomy is attached to `attachment` and is admin-only, as on prod.
- Prod's terms are copied (name, slug, description). The terms are created on staging; no attachment is assigned to any term, so no media item changes.
- Nothing on the site changes: the taxonomy is never shown publicly and is not in the REST API.

## How the owner can test the use case on staging

1. In WP Admin, Media > Library: the "Media types" taxonomy is listed under the Media screen's taxonomy filter (after the apply).
2. Open one image, add a term (for example "Image") in the Media types box, save. The term stays on that attachment only.
3. Check the term on the attachment in the Media Library list (admin column).
4. Remove the term and save to undo. Nothing on the front end changes.

## Prod's terms (read-only command, for the peer to run on prod)

```bash
wp --path=<prod public_html> term list kits_media_type --fields=name,slug,description --format=json > ~/aw-media-type-terms-prod.json
```

Then copy the file to the staging server and pass it as `SCF_TERMS`. The read-only command does not change prod.

## Notes

- The term list is not in this repo; it comes from prod only.
- The apply script (`tools/staging/scf-apply.sh`) creates the taxonomy only if it does not already exist, and copies only terms whose slug is missing.
