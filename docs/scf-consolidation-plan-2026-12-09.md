# SCF consolidation and taxonomy v2: our own types (plan, 9 Dec 2026)

Scope: campaign, news, legal (Library), press, opportunity, social, and post (profile and resource). DirectoryWeb listing groups are **parked** (owner: "skip plugins"; see `docs/scf-plan-removals-2026-12-09.md`).

Sources: the staging SCF dump (`docs/staging-live/scf-dump/`, read-only), the staging ACF export (`docs/staging-live/acf-export-staging/`, read-only), and `docs/taxonomy-audit-2026-12-09.md`. Nothing is changed by this plan. The apply script comes after the owner decides the open items.

Rules kept throughout: field **names and keys are not changed**, so no meta is renamed and no value moves; trashed definitions are not deleted without an owner yes; backup before any apply, outside the web root.

## 1. Groups for our types: now and proposed

| Post type | Now (groups, published fields) | Proposed |
|---|---|---|
| Campaign (`aw_campaign`) | 7 groups: Campaign details 4, Dates and state 1, Campaign document 1, Organisations 1, Outcome 1, Letters and share 1, Social search terms 1 | **One group, "Campaign", with tabs**: Details, Dates and state, Document, Organisations, Outcome, Letters and share, Social search terms. 10 fields. |
| Library (`aw_legal`) | 2 groups: Library source 3, Library document 7 (plus trashed duplicate 35315, 0 fields) | **One group, "Library", with tabs**: Source, Document. 10 fields. |
| News (`aw_news`) | 1 group: News source 4 | Keep. Linked campaigns moves in (section 2). |
| Press (`aw_press`) | **PHP only** (not in the DB): Press coverage, 11 fields | **Move into SCF** as a DB group, same field keys, same location (section 2). |
| Opportunity (`aw_opportunity`) | 1 group: Opportunity details 15 | Keep as one group. |
| Social (`aw_social`) | 1 group: Social post 12 | Keep as one group. |
| Post, profile (`post`, tag `profile`) | 1 group: Profile details 20 (plus trashed duplicate 35385, 0 fields) | Keep. Trash copy goes only on owner yes. |
| Post, resource (`post`) | 1 group: Resource details 6 | Keep. |
| Linked campaigns (6 types) | **PHP only**: 1 relationship field `kits_campaign` | **Move into SCF** as a DB group, same key and locations (section 2). |

Tabs: SCF tabs are a field type inside one group, so consolidation keeps every field key and only moves each field under a tab. Field order within each tab stays as now.

Counts for "Campaign" (10) and "Library" (10) are the published fields in the dump. Each "field key" is kept.

## 2. PHP-only groups moved into SCF

These two exist in PHP only (the DB dump has no row for them). Moving them into SCF creates DB groups with the same keys. The field definitions come from the staging export.

**Press coverage** (`group_aw_press`, location: `aw_press`):

| Field name | Field key | Type | Label |
|---|---|---|---|
| `aw_press_url` | `field_kits_press_url` | url | Link to the coverage |
| `aw_press_publisher` | `field_kits_press_publisher` | text | Publisher |
| `aw_press_date` | `field_kits_press_date` | text | Date (YYYY-MM-DD) |
| `aw_press_format` | `field_kits_press_format` | select | Format |
| `aw_press_platform` | `field_kits_press_platform` | select | Platform |
| `kits_press_about` | `field_kits_press_about` | post_object | Who the item is about |
| `aw_press_logo` | `field_kits_press_logo` | image | Publisher logo |
| `aw_press_account` | `field_kits_press_account` | text | Account handle |
| `aw_press_thumb_src` | `field_kits_press_thumb_src` | url | Thumbnail source URL |
| `aw_press_video` | `field_kits_press_video` | url | Video embed URL |
| `aw_press_notes` | `field_kits_press_notes` | textarea | Notes (not shown) |

**Linked campaigns** (`group_kits_campaign`, locations: `aw_news`, `aw_legal`, `post`, `aw_press`, `aw_opportunity`, `aw_social`):

| Field name | Field key | Type | Label |
|---|---|---|---|
| `kits_campaign` | `field_kits_campaign` | relationship | Linked campaigns |

Risk: the press group's `post_object` (`kits_press_about`) and `relationship` fields point at stored IDs. Moving the definition does not change stored values, but the dry run must confirm each field still reads its stored values on staging before any prod move.

## 3. Taxonomy v2 items for our types

| Item | What | Status | Proposed decision |
|---|---|---|---|
| **#2** `kits_media_type` | Duplicates the attachment MIME type (Image 83, Icon 1 on prod), no reader in the repo, not on staging. | Prod only. | Owner decision: unregister on prod once kits-core registration is confirmed not needed. Terms stay in the database. |
| **#7** empty content types | `kits_content_type`, 26 terms (staging read, peer, 9 Dec). **Zero count:** Fellowship (1330), Grant (1331), Guidance (1322): these are not staging-only, so they stay. Page (2709), Form (2715), Survey (2716), Timeline (2717): staging-only IDs, count 0. **In use:** Template (2710) 6, Profile (2705) 1, Opportunity 3, Event 2, Order 1, Internship 1, FAQ 1, and the rest. | Open. Recommendation: **hide** Page, Form, Survey, Timeline (staging-only, unused). **Keep** Fellowship, Grant, Guidance; check their prod counts before any hide. | Owner decides keep or hide per term. Hide = not offered in the picker. Nothing is deleted. The apply script does not hide terms. |
| **#8** staging test terms | Answered by the staging read: Form (2715), Page (2709), Survey (2716) and Timeline (2717) are in **`kits_content_type`**, all count 0, all staging-only IDs. None is in `kits_media_group`. | Recommendation: **hide** all four on staging. Never on prod. | Owner confirms. No term is deleted. |
| **#8b** media group zero-count terms | `kits_media_group`, 17 terms. Count 0 and staging-only (IDs 2718–2722): Page image, Resource image, Opportunity image, Profile photo, Share image. The other 12 are in use (e.g. Listing photo 3052, News image 2443). | Recommendation: **hide** all five on staging. | Owner confirms. No term is deleted. |

## 4. Open decisions for the owner

1. Approve the "Campaign" and "Library" group consolidation (tabs; keys unchanged).
2. Approve moving the Press coverage and Linked campaigns groups into SCF.
3. Approve trash of the two trashed duplicate groups (35315 Library document, 35385 Profile details), each with no fields. Not before a yes.
4. #2: unregister `kits_media_type` on prod?
5. #7: which `kits_content_type` terms to keep? Count 0: Fellowship, Grant, Guidance. Count 1–3: Opportunity (3), Event (2), Order, Internship, Profile, FAQ (1 each). Keep or trim each.
6. #8: which staging test terms to remove? The four names from the audit (Form, Page, Survey, Timeline) are not in `kits_media_group`. Confirm where they exist, or confirm there are none, once the term lists below are in.

**Term lists to run on staging (read-only) before #8 is decided:**

```bash
wp --path=<public_html> term list kits_media_group --fields=term_id,name,slug,count --format=csv
wp --path=<public_html> term list kits_content_type --fields=term_id,name,slug,count --format=csv
```

The second command also confirms whether Form, Page, Survey and Timeline exist in `kits_content_type`.

## 5. Next steps

1. Done: #7 counts from the staging report (`docs/staging-live/aw-dup-report.txt`). #8 still needs the two term lists above.
2. Dry run of the two PHP-only groups on staging (read-only): each field's stored values are read through the SCF definition before and after.
3. Apply script with backup (outside the web root) and rollback, after the owner's answers above.


## 6. Plugin-owned items: plugin gets the first vote (9 Dec 2026)

Owner rule: plugins bring their own schema and taxonomy, so SCF must not define anything a plugin owns. For each SCF row that defines a plugin-owned field group, post type or taxonomy, the table gives the plugin's own registration in this repo (file:line). Retire means set the SCF row to `acf-disabled`: no delete, no meta changed. If there is no plugin registration, the row is flagged instead. Every row below is from the staging dump (`docs/staging-live/scf-dump/`).

| Staging row | Kind | Plugin registration (repo) | Decision |
|---|---|---|---|
| `post_type_planweb_entry` (35509) | acf-post-type | `plugins/planweb/includes/store.php:30` registers `PLANWEB_TYPE` (`planweb_entry`, store.php:15), gated by `planweb_on()` (store.php:27–29) | **Flag.** The args differ: SCF's definition has no `capability_type` or `map_meta_cap`, which the plugin sets (`store.php:41–44`). Retiring it would change PlanWeb's capabilities. |
| `taxonomy_planweb_type` (35499) | acf-taxonomy | `store.php:55` registers each key of `PLANWEB_TAXONOMIES` (store.php:19) | **Retire**, same guard. |
| `taxonomy_planweb_channel` (35500) | acf-taxonomy | same, store.php:20 | **Retire**, same guard. |
| `taxonomy_planweb_owner` (35501) | acf-taxonomy | same, store.php:21 | **Retire**, same guard. |
| `post_type_directoryweb_listing` (35508) | acf-post-type | DirectoryWeb 1.7.0 (staging, peer read): `plugins/directoryweb/includes/core/bootstrap.php:42`. Not in this repo; the 1.2.0 copy registers `aw_listing` (bootstrap.php:20). | **Retire** when the DirectoryWeb plugin is active (`active_plugins`). |
| `group_directoryweb_listing*`, 8 published (35238, 35254, 35323, 35349, 35380, 35400, 35425, 35474) | acf-field-group | DirectoryWeb 1.7.0 ships its own acf-json with these 8 groups (peer, staging read). Proof: `plugins/directoryweb/directoryweb.php:139` `acf/settings/load_json` (1.7.0, staging grep). | **Retire** only if, at apply time, ACF loads the key from a DirectoryWeb acf-json folder (`json_group_loaded()`). After apply the script checks each group still resolves from that JSON; if not, the check fails and the run rolls back. |
| `group_aw_listing_registrations_in` (35241), `group_aw_listing_removed_in` (35335) | acf-field-group | Not in `DIRECTORYWEB_SCF_GROUPS` (directoryweb.php:120). | **Flag.** |
| `taxonomy_kits_place` (35498) | acf-taxonomy | `plugins/directoryweb/includes/content-places.php:25` (1.2.0). | **Flag.** Staging runs 1.7.0, so the registration is unverified. |
| `taxonomy_kits_campaign_link` (35494) | acf-taxonomy | Kits Core mu-plugin `includes/campaign-links.php:28` registers `KITS_CAMPAIGN_LINK`; that constant is set from the rename at `taxonomy-rename.php:69-70`. | **Flag.** The args differ: SCF's `object_type` includes `aw_social`, which `KITS_CAMPAIGN_LINK_TYPES` (`campaign-links.php:23`) does not. Kept as an SCF row. |
| `taxonomy_kits_media_group` (35493), `_content_type` (35495), `_source` (35496), `_animal` (35497) | acf-taxonomy | Kits Core: `plugins/kits-core/includes/content-taxonomies.php:43,64,85`, `media-groups.php:29`, `campaign-links.php:28`. | **Flag.** Kits Core mu-plugin (`mu-plugins/animalwrites-kits-core/`) on staging. These four are kept as FLAGs. The mu-plugin's post types `aw_report` (`includes/forms/reports.php:51`) and `aw_volunteer` (`includes/forms/volunteers.php:40`) have no SCF row in the staging dump, so there is nothing to retire. |
| `kits_media_type` | acf-taxonomy (to be created, item 5) | **No plugin registers it.** No `register_taxonomy` hit in `plugins/` or the theme, and no git history for it. | **Site-owned. Item 5 stays.** |
| `group_aw_campaign*`, `group_aw_legal*`, `group_aw_news`, `group_aw_opportunity`, `group_aw_social`, `group_aw_profile`, `group_aw_resource`, the `aw_*` post types | groups, post types | No plugin ships these keys or registers these types. RankWeb has no ACF code or `acf-json/`. | **Site-owned. Kept.** |

**What was checked, and what was not.** Repo proof is file:line in this repo's plugin code. DirectoryWeb 1.7.0 and the Kits Core mu-plugin are staging-only, so their proof comes from the peer's staging read. The run's guards decide retirement at apply time; the peer confirms the plugin file name (`directoryweb/directoryweb.php` is assumed) and the ACF load path in the dry run. Name matches between an SCF field and plugin code (for example, RankWeb mentions in `group_aw_campaign`) are not registrations, and they are not counted here. The field-level "plugin wins" check is still open.

**Apply script (`tools/staging/scf-apply.php`, item 4).** Dry run by default. A row is retired only when its guard holds and its args match the plugin's registration. Each retire candidate carries the plugin's args (taken from the file and line it cites), and the dry run prints a COMPARE line for each. Any difference or a missing guard leaves the row in place. The three PlanWeb taxonomies match and can retire while PlanWeb is on. The PlanWeb post type and the Linked campaigns taxonomy differ, so they stay. The eight DirectoryWeb groups are compared field by field with the plugin JSON. Backup covers `acf-post-type` rows as well; rollback restores them.
