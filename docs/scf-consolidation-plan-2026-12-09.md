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
| **#7** empty content types | `kits_content_type` near-empty terms. Staging (peer): 26 terms, Fellowship 0, Grant 0, Guidance 0 (count from the staging report, not yet seen here). Prod audit: Fellowship 0, Grant 0, Opportunity 0, Guidance 0, Event 2, Order 1, Internship 1, Profile 1, FAQ 1. | Open. The report's full counts are not in this worktree. | Owner decision per term: keep for the planned set, or trim. Nothing is removed by this plan. |
| **#8** staging test terms | `kits_content_type`: Form, Page, Survey, Timeline. `kits_media_group`: five extra names (not named in the audit). | Open. The five `kits_media_group` names are not confirmed. | Remove on staging only, after the owner names the five and confirms. Never on prod. |

## 4. Open decisions for the owner

1. Approve the "Campaign" and "Library" group consolidation (tabs; keys unchanged).
2. Approve moving the Press coverage and Linked campaigns groups into SCF.
3. Approve trash of the two trashed duplicate groups (35315 Library document, 35385 Profile details), each with no fields. Not before a yes.
4. #2: unregister `kits_media_type` on prod?
5. #7: which empty `kits_content_type` terms to keep (Fellowship, Grant, Opportunity, Guidance, and the others under 3 objects)?
6. #8: which `kits_media_group` names are the five staging test terms?

## 5. Next steps

1. Get the report counts for #7 and #8 (the staging report at `~/aw-dup-report.txt`, copied into the worktree).
2. Dry run of the two PHP-only groups on staging (read-only): each field's stored values are read through the SCF definition before and after.
3. Apply script with backup (outside the web root) and rollback, after the owner's answers above.
