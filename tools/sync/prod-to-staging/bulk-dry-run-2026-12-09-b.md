# Bulk dry run, second pass, 9 Dec 2026

## Third pass: attachments and wp_block accounting (current plan **ce7a5e660b9c**)

Supersedes plan 798c41818b6b. `fix-manual-refs` is now on by default, so the plan hash changed. Read-only on both sites.

**Why 1,609 is not a gap.** Prod has 1,945 attachments with post_date after 28 Nov 12:00 (local). 1,071 of those are rows with IDs ≤ 35053 that staging already has unchanged (the clone copied them). That leaves 874 with IDs above the boundary, plus 2 older ones changed after the clone. The universe of new or changed attachments is therefore **876**, not 1,945. The post_date filter also mixes in pre-clone rows; the clone was at 11:42 GMT (17:12 IST).

| attachments (universe 876) | count | rule |
|---|---:|---|
| copied (add) | 336 | referenced by a synced item (content, block attributes, meta) or attached to an added item |
| file already on staging, mapped by `_wp_attached_file` | 2 | IDs 23370, 23397 (not copied again) |
| not copied, **URL in synced content** (BROKEN-IMAGE RISK) | **0** | checked by path and size-variant stem, against every synced item's content |
| not copied, parent synced but attachment not | 0 | |
| not copied, **not referenced by any synced item** | **538** | nothing in a synced item points at them; they stay on prod only |

Matching is by `_wp_attached_file` path, not GUID (GUIDs carry the domain). The 538 are the only prod attachments the plan leaves out, and none is referenced by a synced post.

**wp_block accounting.** Prod post-clone wp_block: 35. Plan: 2 added + 33 "copies" = 35.
- The 33 copies are matched by prod postmeta `_aw_imported_from_staging = 'date:stagingID'` (the ID of the staging block prod was copied from). Each is then checked: same title on staging 33/33; same content after domain swap 32/33. **One content mismatch is not yet identified.** It stays skipped; check it before the apply.
- Staging has 39 wp_block rows: the 33 copies, the 2 adds (they get new IDs), and 4 staging-only.

**Also fixed in this pass:** `fix-manual-refs` is on by default in `sync.php` (opt out with `no-fix-manual-refs`). Campaign 38079 (14 refs) and 31896 (2 refs) are rewritten by the plan, so the remapped IDs resolve.

The next section of this file (second pass) is unchanged apart from the counts above.

---

Read-only on both sites. Nothing written. Plan files are on the server in `~/aw-sync-dryrun/state/` (report, actions, plan json, touch ids, backup, tables plan).

## Red flags (read first)

1. **Remap touches every add.** All 662 post adds get a new staging ID (planner allocates). Of those, 298 are news, 336 attachments, 21 legal, 2 wp_block, 1 press, 4 posts. The brief's "~298 collisions" is the news count only.
2. **Counts differ from the brief.** Today's plan: attachments +336 adds and 2 updates (brief said +576); wp_block +2 adds and 33 skipped (brief said +35). Likely the brief counted changed rows across statuses. Confirm before the owner relies on either figure.
3. **33 prod wp_block rows skipped** because they came from staging blocks (38093–38125). If prod copied them from staging, skipping is right; the owner should confirm.
4. **Staging-edited rows protected, reported as conflicts (not overwritten):** aw_legal 144, aw_legal 145 (both changed since clone), post 32022 (both changed).
5. **Two hand-synced campaigns still hold post-clone prod IDs:** campaign 38079 (14 refs) and 31896 (2 refs). Left as they are unless `fix-manual-refs` is passed.
6. **Trashed on prod, kept on staging:** posts 29932–29940 and page 29944. Not deleted.
7. **Plugin red flags:** Action Scheduler (prod 10,762 jobs vs staging 3,246); FluentCRM campaigns/emails/funnels (sends must be off on staging first); mailweb queue (prod 74, staging 171); Bit Social and Hostinger Reach hold account tokens or contacts on staging only; AutomatorWP is empty on both but can act on events.
8. **Renamed copies on staging** (insightweb_*, prodsync_*, sourceweb_*, rankweb_*, pc_*): the owner must say which set is live. Syncing into the prod names may write rows staging plugins do not read.
9. **Keyword curation conflicts:** aw_si_keywords 8,018 differing rows, 4,210 rows without a date (never added automatically).
10. **Listings left out:** aw_listing → directoryweb_listing split (migrated after clone ID 35054). Owner decision; no listing rows are in any plan.
11. **Advanced Ads** is active on staging only; ad slots render only there.

## Posts (plan 798c41818b6b, re-run today, same hash)

| type | add | update | conflict | skip | done |
|---|---:|---:|---:|---:|---:|
| aw_news | 298 | 49 | 0 | 0 | 0 |
| attachment | 336 | 2 | 0 | 0 | 0 |
| aw_legal | 21 | 81 | 2 | 0 | 0 |
| aw_press | 1 | 1 | 0 | 0 | 0 |
| aw_campaign | 0 | 1 | 0 | 0 | 2 |
| wp_block | 2 | 0 | 0 | 33 | 0 |
| post | 4 | 12 | 1 | 5 | 0 |
| page | 0 | 1 (Home, see home plan) | 0 | 1 | 0 |

Files: 1,306 files, 166.9 MB, copied only where missing; never overwritten. Terms: 1.

## Plugin tables (class a, safe to add/update when the apply path is built)

| table | plugin | add | update | conflict | notes |
|---|---|---:|---:|---:|---|
| wp_aw_enrich | SourceWeb enrich queue | 1,224 | 1 | 0 | |
| wp_aw_form_raw | kits forms | 83 | 0 | 14 | personal data |
| wp_aw_camp_letters | kits | 11 | 0 | 0 | personal data |
| wp_aw_si_keywords | InsightWeb | 0 | 0 | 8,018 | 4,210 no-date; owner decision |
| wp_fc_subscribers | FluentCRM | 48 | 1 | 0 | sends off on staging first |
| wp_fc_subscriber_meta / _pivot / _notes | FluentCRM | 244 / 131 / 18 | 0 | 5 / 0 / 0 | personal data |
| wp_fc_meta | FluentCRM | 0 | 0 | 2 | |
| wp_fluentform_entry_details | FluentForms | 1,375 | 0 | 0 | personal data |
| wp_fluentform_submissions | FluentForms | 68 | 0 | 0 | personal data |
| wp_fluentform_submission_meta | FluentForms | 134 | 0 | 2 | personal data |
| wp_rank_math_redirections | Rank Math | 80 | 0 | 0 | |

Options: 2 config keys to add from prod; 9 differing config keys left as conflicts (includes `aw_deployed_head`); 15 staging-only kept. About 465 operational-state options (logs, queues, caches, watchdogs) and secret-looking names are never synced.

## Never sync

- siteurl, home, active_plugins, cron, rewrite_rules, transients, user roles, staging-guard and mail settings, API keys and secrets.
- Action Scheduler, FluentCRM campaign/funnel tables, mailweb queue, AutomatorWP, Bit Social, Hostinger Reach (see red flags).
- Renamed copies on staging (insightweb_*, prodsync_*, sourceweb_*, rankweb_*, pc_*) until the owner says which set is live.
- Listings (aw_listing / directoryweb_listing).

## Home-only (separate plan)

Home plan **50d48e549793** on the server (`home-50d48e549793.md`), backup written and validated (`backup-home-50d48e549793.sql`, 1 post row, 20 postmeta rows). Apply is not run.

Changes: post_content, post_title, post_name, post_excerpt, post_modified and _gmt from prod (domain swapped); meta rank_math_title and rank_math_focus_keyword from prod; `_aw_focus_history` added. Staging's three ad slots kept; prod's are replaced in order.

## Commands (owner runs writes)

```bash
bash tools/sync/prod-to-staging/home.sh plan
bash tools/sync/prod-to-staging/home.sh backup <NEW_HASH>
bash tools/sync/prod-to-staging/home.sh apply  <NEW_HASH>
bash tools/sync/prod-to-staging/home.sh verify
```

Re-plan first: the hash changes when prod changes.
