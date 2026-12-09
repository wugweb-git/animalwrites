# Listing storage: DirectoryWeb 1.7.0 on staging vs production (aw_listing), 9 Dec 2026

Read-only on both sites. Nothing changed. Migration written but **not run** (`listing-rename-back.sql`, rollback `listing-rename-back-rollback.sql`).

## Red flags (read first)

1. **A database migration alone will not work.** DirectoryWeb 1.7.0 on staging hard-codes `directoryweb_listing` in 32 plugin files, and the staging site layer (`wp-content/mu-plugins/animalwrites-directoryweb/`) uses the same name in its own code. Once the rows say `aw_listing`, the plugin's own query, single template (`single-directoryweb_listing.html`) and `gov-verified` hooks stop matching. Listings would vanish from the Directory. A code change (or the prod 1.2.0 plugin, which needs kits-core 1.1.0, which staging does not have) must come first. Neither is in this repo.
2. **The rename is partial on staging, and some listing data is not on staging under the new name.** 44 field keys were renamed `aw_X` → `directoryweb_X`. Others stayed `aw_` (for example `aw_address`, `aw_state_code`, `aw_district_code`, `aw_enrich_*`, `aw_phones`). For 17 of the 44, staging has **fewer** rows than prod, a total of **1,155 rows**: `gallery` 405 short (1,886 vs 1,481), `maps_url` 344 (1,063 vs 719), `place_id` 344 (1,057 vs 713), `website` 10, `services_on` and `services_source` 6 each, plus smaller gaps. A reversal restores only what staging has. Those rows exist on prod only.
3. **Staging has 1.7.0-only place relations:** 9,305 `kits_place` term relationships on listings. Prod has none on listings. Left out of the default migration; a decision for the owner (step 6 in the SQL).
4. **Claim post type renamed:** `aw_claim` (prod) → `directoryweb_claim` (staging). Both have 0 posts, so no listing URL changes, but any link to a claim URL would change.
5. **The staging mu-plugin and plugin are not in this repo**, so no code change can be reviewed or versioned here.

## Inventory: what 1.7.0 changed on staging

| area | prod (DirectoryWeb 1.2.0, aw_listing) | staging (DirectoryWeb 1.7.0, directoryweb_listing) | difference |
|---|---|---|---|
| plugin | `directoryweb` 1.2.0 (active), `kits-core` 1.1.0 (active) | `directoryweb` 1.7.0 (active); no `kits-core` (site layer in mu-plugins instead) | version and dependency |
| post type | `aw_listing` | `directoryweb_listing` (registered in `includes/core/bootstrap.php:42`) | renamed |
| post rows | publish 7,565; draft 1,669; pending 147; trash 27 | same counts; auto-draft 7 more | same, plus 7 auto-drafts |
| claim post type | `aw_claim` (0 posts) | `directoryweb_claim` (0 posts) | renamed |
| listing field meta keys | `aw_X` (44 names) | `directoryweb_X` (the same 44 names) | renamed, partially: 44 of ~140 keys; underscore keys (`_aw_*`) unchanged |
| meta row counts | see red flag 2 | | 1,155 rows short on staging |
| term relationships | `aw_city` 9,305; `category` 2; `kits_animal` 3,624; `post_tag` 15,660 | `aw_city` 9,305; `category` 2; `kits_animal` 3,624; `kits_place` 9,305; `post_tag` 15,632 | +`kits_place` 9,305 (staging only); `post_tag` 28 fewer on staging |
| terms | `aw_city` 820; `aw_court` 3; `kits_place` 820; … | same | none |
| options | `directoryweb_caps`, `directoryweb_rewrite_ver` 1.2.0, `directoryweb_content_places_last`, `aw_listing_type_children` | `directoryweb_caps`, `directoryweb_rewrite_ver` 1.7.0, `directoryweb_fields` (16,962 bytes), `directoryweb_listing_types`, `directoryweb_form_mappings`, `directoryweb_ff_forms`, `directoryweb_place_counts`, `directoryweb_places_rewrite`, `aw_listing_type_children` | new 1.7.0 config on staging; no `aw_` option renamed |
| transients | `directoryweb_claim_rows`, `directoryweb_facet_*`, `directoryweb_stats` | `directoryweb_claim_rows`, `directoryweb_verified_count` | cache only, may be dropped |
| rewrite | `aw_listing` slug `directory/org`, `has_archive` `directory` | `directoryweb_listing` slug `directory/org`, `has_archive` `directory` | identical slug and archive; query vars renamed (`aw_listing`→`directoryweb_listing`, `aw_dir`→`directoryweb_dir`) |
| aw_hub_pages | `aw_listing` → page 8945 | `aw_listing` and `directoryweb_listing` → page 8945 | both keys on staging |
| GUID strings | `?post_type=aw_listing&p=N` | same (GUIDs were not rewritten) | none |

## URL impact (listings stay at /directory/org/{slug}/)

Checked on both sites with `wp rewrite list` and `get_permalink`:
- Single listing: `/directory/org/{slug}/` on both. Sample: `/directory/org/s-s-veterinary-hospital/` on prod and staging. Rule `directory/org/([^/]+)/?` is identical, only the query variable differs (`aw_listing` vs `directoryweb_listing`).
- Directory archive: `/directory/` on both (`has_archive` `directory`, hub page 8945).
- Place pages `/directory/{state}/…`: the same regex on both (`^directory/(?!org/|page/|feed/)(.+?)/?$`). Query variable `aw_dir` → `directoryweb_dir`.
- Claims: `aw_claim` → `directoryweb_claim`. 0 posts, so no current listing URL changes, but a claim URL path changes (`/aw_claim/…` → `/directoryweb_claim/…`).
- Staging answers anonymous requests with a login redirect (the staging guard), so live URL checks on staging are not possible from outside. The rewrite and permalink checks above are the substitute.

Nothing about the listing URLs needs redirects, provided the plugin code keeps the same rules.

## Migration (written, not run)

`listing-rename-back.sql`, in one transaction, each step with an expected count:
0. Backup (three `mysqldump --where` commands in the file's header; restoring the dump is the preferred rollback).
1. Key map of the 44 names.
2. Collision check: no listing may have both names for the same field (expect 0).
3. Count of field rows before the update.
4. Rename the 44 keys.
5. Post types: 9,415 listing rows to `aw_listing`; claims to `aw_claim` (0 rows).
6. OPTIONAL: delete the 9,305 `kits_place` relations on listings (default off).
7. Stop-check: no directoryweb field names left on listings (expect 0).
Then `wp rewrite flush` and `wp cache flush`. **Not before** the code change in red flag 1.

Rollback: `listing-rename-back-rollback.sql` reverses the renames, or restore the step 0 dump.

## Decision needed from the owner

- Keep staging on DirectoryWeb 1.7.0 and `directoryweb_listing` (the code's own name), and record the difference from prod as deliberate, **or**
- Change the code (a DirectoryWeb 1.7.x build that reads `aw_listing`, plus the staging site layer), then run the migration, **or**
- Move staging to prod's 1.2.0 (copy from prod's plugin folder; install kits-core 1.1.0; the 1.7 site layer would then need removing). This drops the 1.7 features.

Also to decide: the 1,155 missing field rows (copy them from prod for listings unchanged since the clone, or leave), and the 9,305 `kits_place` relations.

## Commands (for later, not run)

```bash
# backup (step 0)
mysqldump --single-transaction --no-create-info --skip-extended-insert --replace DBNAME wp_posts --where="post_type IN ('directoryweb_listing','directoryweb_claim')" > listing-rename-backup-DATE.sql
# after the code is ready and the owner says go:
mysql DBNAME < listing-rename-back.sql
wp --path=STAGING rewrite flush && wp --path=STAGING cache flush
# rollback
mysql DBNAME < listing-rename-back-rollback.sql
```
