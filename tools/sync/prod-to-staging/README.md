# Prod → staging content sync

Brings production content that staging lacks onto staging without overwriting staging's own work. Production is only read. Dry run is the default.

- `sync.sh`: runs on the server. `plan` (default), `backup HASH`, `apply HASH`, `verify`.
- `sync.php`: the planner and applier, run by `sync.sh` through `wp --path=STAGING eval-file`.
- `dry-run-2026-12-09.md`: the dry run of 9 Dec 2026 (plan `798c41818b6b`), with `dry-run-2026-12-09-actions.tsv` listing every item.

## What it does

| Case | Action |
|---|---|
| Prod item added after the clone (post, page, aw_news, aw_legal, aw_press, aw_campaign, wp_block; publish, private, draft, pending, future) | **add** with a new staging ID |
| Pre-clone item that prod changed and staging did not | **update** |
| Changed on both sides | **conflict**: reported, not touched |
| Attachments used by a synced item (`_thumbnail_id`, ID meta, block attributes, `wp-image-N`, gallery ids, or `post_parent`) | **add**, and copy their files if missing |
| Prod item trashed, staging item deleted, blocks prod imported from staging, hand-synced campaigns 38079 and 31896 | **skip** / **done** |
| Listings, revisions, `od_url_metrics`, `googlesitekit_*`, `jb_store_*`, `wp_navigation`, `wp_template(_part)`, `wp_global_styles`, ACF/SCF, users, options, comments | never touched; counted in the report |

- **Clone boundary.** IDs up to 35053 are the same row on both sites. 35053 was measured on 9 Dec: every ID up to it has the same type and date on both sites, except 960 listings that changed from `aw_listing` to `directoryweb_listing`. The clone time is 2026-11-28 11:42:22 GMT. Staging counts as "untouched" when its `post_modified_gmt` is at or before that time, or equals the value recorded by the last sync.
- **IDs.** Prod IDs after 35053 collide with staging rows, so added items get new staging IDs. Every reference is rewritten through the map. Unknown meta keys that look like IDs are reported, not rewritten.
- **Idempotent.** Each synced item gets `_aw_sync_prod_id` (the prod ID) and `_aw_sync_prod_modified_gmt` on staging, and staging `post_modified` is set to prod's. A second run therefore plans nothing. `map.json` (prod ID → staging ID) is written after each apply.
- **Meta on update.** Prod keys replace the same keys only where the values differ. Keys that exist only on staging are kept. Terms are matched by slug and created when missing. Taxonomies not registered on staging are skipped and reported.
- **URLs.** `http(s)://(www.)animalwrites.in` becomes `https://staging.animalwrites.in`, including JSON-escaped and serialized values (re-serialized safely).
- **Safety.**
  - Prod runs in a `READ ONLY` transaction, and only `SELECT` is allowed.
  - The run refuses unless `home` is staging and the two databases differ.
  - `apply` recomputes the plan and refuses unless its hash equals the hash that was reviewed and backed up.
  - All database writes run in one InnoDB transaction (any failure rolls back everything).
  - Files are copied only when missing and are never overwritten.

## Plugin and other tables (plan only)

`bash sync.sh tables` runs `tables.php`: inventory, classification (a to d) and dry-run counts for every non-core table, plus the wp_options diff with secret-looking names listed and redacted. It writes `tables-report-<date>.md` and `tables-plan-<date>.tsv` and changes nothing. No apply exists for these tables yet: the red flags in `dry-run-2026-12-09.md` must be decided first.

## Commands for the orchestrator

Run the steps back to back. Prod is live, so a new news item changes the plan hash, and `apply` then refuses. If that happens, run `plan` and `backup` again.

```bash
W="$HOME/Documents/GitHub/Animal Writes/.claude/worktrees/prod-staging-sync-d220fb/tools/sync/prod-to-staging"
ssh -i ~/.ssh/hostinger_aw -p 65002 u544169507@46.28.45.135 'mkdir -p ~/aw-sync/tool ~/aw-sync/state'
scp -i ~/.ssh/hostinger_aw -P 65002 "$W/sync.php" "$W/sync.sh" u544169507@46.28.45.135:aw-sync/tool/
```

1. Plan (read-only on both sites). It prints `PLAN <hash> adds=… updates=… files=… terms=…` and writes `~/aw-sync/state/report-<hash>.md`.
   ```bash
   ssh -i ~/.ssh/hostinger_aw -p 65002 u544169507@46.28.45.135 'bash ~/aw-sync/tool/sync.sh plan'
   ```
2. Backup: a targeted mysqldump of the staging rows the plan updates, plus the term tables. It refuses when the `wp_posts` row count is not equal to the update count.
   ```bash
   ssh -i ~/.ssh/hostinger_aw -p 65002 u544169507@46.28.45.135 'bash ~/aw-sync/tool/sync.sh backup HASH'
   ```
3. Apply.
   ```bash
   ssh -i ~/.ssh/hostinger_aw -p 65002 u544169507@46.28.45.135 'bash ~/aw-sync/tool/sync.sh apply HASH'
   ```
4. Verify. Expect `adds=0 updates=0 files=0 terms=0`. The conflicts stay listed.
   ```bash
   ssh -i ~/.ssh/hostinger_aw -p 65002 u544169507@46.28.45.135 'bash ~/aw-sync/tool/sync.sh verify'
   ```
5. Spot check the result on staging: post and meta counts, then a few URLs.
   ```bash
   ssh -i ~/.ssh/hostinger_aw -p 65002 u544169507@46.28.45.135 'wp --path=~/domains/staging.animalwrites.in/public_html --skip-plugins --skip-themes db query "SELECT p.post_type, COUNT(*) FROM wp_posts p JOIN wp_postmeta m ON m.post_id=p.ID AND m.meta_key=\"_aw_sync_prod_id\" GROUP BY 1; SELECT COUNT(*) FROM wp_postmeta WHERE meta_key=\"_aw_sync_prod_modified_gmt\";"'
   ```
   Then, signed in, open `/news/` and one added news item with its picture, `/legal/`, and Home (page 57 is updated from prod, see the red flags).

To also rewrite the prod IDs left inside the two hand-synced campaigns (see the red flags), add `fix-manual-refs` after the mode in steps 1 to 3 (`sync.sh plan fix-manual-refs`, and so on). It runs once per campaign: afterwards each campaign is marked `_aw_sync_refs_fixed`.

## Rollback (only with the owner's word)

`H` is the applied hash, `ST` the staging root, and `IDS` the comma list from `touch-$H.ids`.

1. Restore the updated rows.
   1. Remove the current values of the touched IDs: `wp --path=$ST db query "DELETE FROM wp_postmeta WHERE post_id IN ($IDS); DELETE FROM wp_term_relationships WHERE object_id IN ($IDS);"`
   2. Load the backup: `wp --path=$ST db query < ~/aw-sync/state/backup-$H.sql`.
2. Added rows. Their staging IDs are in `applied-$H.json` (`new`), and every added row carries `_aw_sync_prod_id`. Unpublishing them to draft is the non-destructive route. Deleting them is the owner's call.
3. Copied files are listed in `copied-$H.txt`.
4. A term the apply created has an ID at or above the `AUTO_INCREMENT wp_terms` value recorded at the top of the backup.
