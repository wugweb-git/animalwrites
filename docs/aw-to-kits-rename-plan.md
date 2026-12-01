# `aw_` to `kits_` rename plan (1 Dec 2026): a plan only, nothing is run

Done already: every taxonomy (18 Nov; PlanWeb's three are in PR 185, run on the owner's click). Not done: the items below. Counts were read from the repo and from live (read only) on 1 Dec 2026.

## What exists
| Group | Size | Where |
|---|---|---|
| Post types | `aw_listing` 9,408 rows, `aw_news` 2,318, `aw_legal` 184, `aw_opportunity` 22, `aw_press` 74, `aw_social` 32, `aw_campaign` 5 | `wp_posts.post_type`; named in code in 126, 116, 109, 61, 57, 17, 75 files |
| Post meta | 374 distinct `aw_` keys, 311,572 rows (about 3,000 distinct `aw_` names across 390 files, including options, hooks and function names) | `wp_postmeta`, SCF field names, REST fields |
| Options | 436 `aw_` options, 121 distinct names read by code | `wp_options` |
| Term meta, user meta | 134 and 1 rows | `wp_termmeta`, `wp_usermeta` |
| Custom tables | 18 `wp_aw_*` tables (letters, enrich, links, subscribers, volunteers, SourceWeb `si_*` ...) | database |
| REST namespace | `aw/v1`, 45 files | routes, JS clients, the Deploy check |
| Block names | `animal-writes/*`, 71 files; 258 posts hold such blocks | saved block markup in `post_content` |
| CSS classes | `aw-*`, 371 files | theme CSS, patterns, saved markup |
| Field groups | 22 on live, keys `group_aw_*` | SCF JSON, `acf-json/` |

## Order and method (one step per PR, each with undo)
1. **Post types, one at a time**, smallest first: `aw_campaign` (5), `aw_social` (32), `aw_opportunity`, `aw_press`, `aw_legal`, `aw_news`, then `aw_listing` (9,408) last. Use the Taxonomy rename pattern: code reads both names behind a marker option; a Tools screen shows counts, then on the owner's click runs `UPDATE wp_posts SET post_type=new WHERE post_type=old` (and nothing else); a backup option stores the old name and the ids for undo.
   - Touches: `wp_posts.post_type`; SCF post type JSON (`key`, `post_type`, rewrite slug stays); `register_post_type` code; every `WP_Query` `post_type` argument; REST route `rest_base` (kept, so routes do not change); saved blocks that name a post type (Query Loop `postType`: 190 `aw_legal`, 205 `aw_news`, 180 `aw_campaign` posts mention them); term relationships follow the post id; `kits_*` taxonomy `object_type`; sitemaps; Rank Math settings keyed by post type; menu items of type `post_type_archive`; the deploy checks.
   - Undo: the same screen, reversed from the backup option.
   - Front end: nothing, provided the rewrite slugs stay (`/news/`, `/library/`, `/directory/org/`). A rewrite flush after each step.
2. **Options, hooks, functions, classes:** a rename only if the owner asks, per plugin, with a one-time option copy (`get_option` falls back to the old name for one release, then a cleanup step). No visible change.
3. **REST namespace `aw/v1` to `kits/v1`:** register both for one release; move JS clients; drop the old after a release. Undo: keep both. Visible: none to visitors; external clients (workers repo, GitHub Actions) must switch: coordinate, workers repo is out of scope unless the owner asks.
4. **Meta and SCF field names (about 3,000 names):** only if the owner asks. Each rename is `UPDATE wp_postmeta SET meta_key=new WHERE meta_key=old` plus the SCF JSON field `name`, plus every `get_post_meta` and block binding. It is the riskiest step: 311,572 rows for the 374 keys alone. Per field group, never all at once; the SCF field key (`field_...`) stays, so saved data keeps its link.
5. **Block names `animal-writes/*`:** a block rename needs a block deprecation (old name migrates on edit) or a `post_content` rewrite on 258 posts and the patterns; and Query Loop variations. Visible: none if done right; risk: blocks showing "unsupported content" if missed.
6. **CSS classes `aw-*`:** 371 files, saved in patterns and posts; rename with aliases (both selectors for one release). Pure front-end risk; visible if a selector is missed.
7. **Tables `wp_aw_*`:** `RENAME TABLE` is atomic; do last, per plugin, with `$wpdb` table names read from one function. Undo: rename back.

## What I would not do
Rename field and meta keys, classes and tables in the same release as post types. Each step is its own PR, its own marker, its own undo, and a front-end diff of ten pages before and after.
