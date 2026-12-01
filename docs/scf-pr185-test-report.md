# PR 185: what was tested, where, and what it proved (1 Dec 2026)

## Environments
- **Staging** (staging.animalwrites.in, the Kits test build; Kits Core inactive): read-only checks and SCF imports only. It does not run this branch's PHP.
- **Local WordPress** (WordPress Playground CLI, WordPress latest, PHP 8.3, SQLite, SCF from wordpress.org), with this branch's `plugins/kits-core`, `plugins/planweb`, `plugins/directoryweb` and `themes/kits-by-wugweb` mounted. It is a fresh install, not a copy of live: no live data, no live plugin set (no Rank Math, no Fluent Forms, no Site Kit). Rule of 24 Oct ("no local test WordPress") was set aside for this because the 1 Dec prompt asked for it; it is a throwaway and is removed afterwards.

## Results (command or probe, then output)
| # | Check | Where | Result |
|---|---|---|---|
| A1 | live REST baseline vs staging dump | live REST, staging | done; differences all known (`docs/scf-dumps/diff-live-vs-staging-1-dec.md`) |
| A2 | admin screens load (10 taxonomies), columns, menus | staging as administrator | pass; new: "Media types" column on the Media list, a "Content types" entry under Pages (the owner attached `page` by hand) |
| A2 | capabilities and REST as administrator and as the editor user `ingest` | staging, `wp eval` with `rest_do_request` | pass: editor can manage and assign the content taxonomies as in code; PlanWeb lists: editor assigns, cannot manage; Media type: editor assigns, cannot manage; Media type has no REST |
| A2 | URLs as administrator | staging | `/`, `/resources/`, `/news/`, `/library/`, `/directory/`, `/directory/org/`, `/about/dr-vishakha-shukla/`, `/volunteer/`, sitemap index: 200. `/claim/`: 500 (staging copy of `directoryweb_head_band`; live 200) |
| A2 | sitemaps | staging vs live | same set of post type sitemaps apart from site-layer extras; not changed by this PR |
| A2 | fill tools dry run | not run | the Tools → Content taxonomies screen is Kits Core; Kits Core is inactive on staging. Not tested |
| A3 | PlanWeb before and after the rename, SCF on | local | pass: before: `planweb_*` once each, one `/wp/v2/planweb_*` route each; after the rename: `kits_plan_*`, terms 7/12/5 unchanged, entry keeps its type, channel and owner, route stays `/wp/v2/planweb_*`; undo returns to the old names |
| A3 | PlanWeb import dry run | not run end to end | unit tests only (123 checks) |
| A4 | PlanWeb Off switch with SCF on | local | pass: On: type, 3 lists, 26 routes; Off: 0 of each; On again: 26 routes back |
| A5 | count callback on Media usage and Media type under SCF | local | pass: callback `_update_generic_term_count` on both; adding 6 files gave count 1 per type, deleting them gave 0 |
| A6 | orphan group removed | repo | done; 0 `kits_card` items on staging |
| A7 | Kits Core code for real: Media type fill, backfill, card removal, rename groups | local | Media type: set on upload (Image, Vector, Document, Archive, Icon, Other), backfill adds only, second run adds nothing. Card removal and rename: unit tests plus the checks above |
| A8 | SCF removed from `active_plugins` (Kits Core refuses a normal deactivation: "Secure Custom Fields stays on while Kits Core is on"), then back on | local | pass for the plugin and theme set mounted: with SCF off every taxonomy (10) and post type (`aw_news`, `aw_legal`, `aw_campaign`, `aw_opportunity`, `aw_listing`, `aw_press`, `planweb_entry`) registers from code; differences from SCF on: `directoryweb_listing` and `aw_social` exist only in the JSON; PlanWeb lists have no labels in code ("Tags"); `delete_with_user` unset; `/`, `/news/`, `/resources/`, REST taxonomies, types, media-groups and sitemap return 200 in both states; the dump after SCF is back on equals the dump from before |

## Not proven
- Not a copy of live: no live data or plugins. `/directory/org/` returned 404 in both states (empty site).
- `aw_social` (module off), Fluent Forms pages, Rank Math, the fill tools, a real PlanWeb import.
- Deleting or deactivating SCF on live: Kits Core blocks a normal deactivation, so "SCF off" is a code-level fallback, not an admin action.
