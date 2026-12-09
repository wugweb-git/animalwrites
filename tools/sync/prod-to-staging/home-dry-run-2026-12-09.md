# Home (page 57) dry run, 9 Dec 2026

Read-only on both sites. Nothing was written to prod or staging. Requested by the staging audit session as a priority job, ahead of the bulk sync. The owner runs the writes.

## 1. Home on each side

| | prod (animalwrites.in) | staging (staging.animalwrites.in) |
|---|---|---|
| post 57 `post_modified` (GMT) | 2026-12-06 18:31:14 | 2026-11-01 09:01:57 |
| post_content length | 15,585 | 24,027 (domain-swapped copy of the 1 Nov state) |
| Last edit relative to clone (28 Nov 11:42 GMT) | after clone | before clone |
| Editor lock (`_edit_lock`) | 1 Dec 05:01 UTC | 1 Dec 05:22 UTC (someone opened the editor; no save since 1 Nov) |

**Classification:** prod changed after the clone, staging did not, so by the rules this is an **update from prod, not a conflict**. Staging's Home has no post-clone edit to protect. The one sign to check first is that prod's version drops content staging still has (section 2), so the owner should confirm the direction before any write.

## 2. Section-by-section diff (top-level blocks, domain-normalised)

| # | prod (9 blocks) | staging (12 blocks) | result |
|---|---|---|---|
| 1 | Hero cover (`animal-writes/hero`) | Hero cover | differs: **prod has an extra intro paragraph** ("Animal Writes — yes, writes. We are an Indian animal rights and welfare publication…") that staging lacks |
| 2 | `[aw_campaign_band]` shortcode | same | identical |
| 3 | `wp:block {"ref":12750}` (Need help now) | same | identical (same ID, same hash on both) |
| 4 | advads/gblock | **What's happening** (`animal-writes/whats-happening`, news query) | staging only |
| 5 | advads/gblock | advads/gblock | differs in position only (see 4) |
| 6 | **Find help near you** (`[aw_find_help compact="1"]`) | **From the Library** (legal query) | not the same section; see 8 |
| 7 | advads/gblock | **Guides** (`post_tag` 1042 query) | staging only |
| 8 | advads/gblock | **Find help near you** | identical to prod 6 |
| 9 | Take action | advads/gblock | differs in position |
| 10 | (none) | India cover (dogs) | staging only |
| 11 | (none) | advads/gblock | staging only |
| 12 | (none) | Take action | identical to prod 9 |

So the real differences are: prod's hero intro paragraph (prod only), and three sections staging has that prod no longer has (**What's happening**, **From the Library**, **Guides**). Prod's 9 sections are all present on staging, except the hero paragraph. Prod's removal of the three sections was made in its 6 Dec edit.

Staging's advads blocks are active because Advanced Ads is active on staging but not on prod (see 3).

## 3. Dependencies

| dependency | prod | staging | note |
|---|---|---|---|
| wp_block 12750 "Need help now" | publish, hash `ce1d969a…`, 54 bytes | identical | No nested refs. Used by Home and Help. Unchanged, so no flag on Help. |
| patterns hero, find-help, animal-law, learn, whats-happening | registered | registered | ok |
| pattern `animal-writes/take-action` | not registered (name is a label on the group; the group renders from its own content) | same | not a render dependency |
| blocks core/*, animal-writes/read-meta, animal-writes/badges | registered | registered | ok |
| advads/gblock | **not registered** (Advanced Ads inactive) | registered | prod shows no ad slots from these 3 blocks; staging shows them. A plugin difference, not a content one. |
| shortcodes aw_campaign_band, aw_find_help | exist | exist | ok. Campaign `lab-animals-rules-2026` = 13848 published on both. |
| post types aw_news, aw_legal, post, page, aw_campaign | exist | exist | ok |
| term 1042 (post_tag "guide") | same slug, same ID | same | Guides query maps by ID and matches on both |
| query IDs in attrs (queryId 41, 43, 44; `pages:0`) | none on prod Home | present on staging Home | these are staging's rebuilt sections; they go away with the update |

## 4. Media and attachment IDs

Attachment IDs referenced by Home (21–26, 8812 featured/Facebook image, 16856/16857 campaign art) exist on both sites with the same `_wp_attached_file`, and the files exist on disk with identical byte sizes on both. **Copy list: none.**

Upload files used in content (`aw1-im5-1536x866.jpeg`, `aw1-im6-1536x866.jpeg`, `aw1-im8-768x1024.webp`, `aw1-im10.jpeg`, `aw1-im11-scaled-768x1024.webp`, `aw1-im12-scaled-768x1024.webp`) are present on staging with the same sizes as prod.

## 5. Meta on post 57

| key | prod vs staging |
|---|---|
| `_aw_focus_history` | prod only (135 bytes); staging has none |
| `rank_math_title` | differs: prod "Animal welfare in India and help near you \| Animal Writes", staging "Animal Welfare in India and Help Near You – Animal Writes" |
| `rank_math_focus_keyword` | differs: prod has more keywords; staging has two |
| `rank_math_facebook_image` | domain-only difference |
| `_thumbnail_id`, `rank_math_facebook_image_id`, `aw_faq`, `aw_faq_line`, `_aw_rm_schema_mid`, `rank_math_schema_WebPage`, `rank_math_seo_score`, `rank_math_analytic_object_id` | identical |
| `_edit_lock`, `_edit_last` | not synced (editor state) |

No `_wp_page_template` key on either side.

## 6. IDs to remap

**None.** Post 57, block 12750, attachments, term 1042 and campaign 13848 all have the same IDs on both sites. The ID map is empty for Home.

## 7. Rows and files to change if the owner says update

- `wp_posts` row ID 57: `post_content` (with prod's domain swapped to staging's, as in the post sync), `post_title`, `post_name`, `post_modified`, `post_modified_gmt`. Staging's `post_status` stays `publish`.
- `wp_postmeta` for ID 57: the rank_math_title and rank_math_focus_keyword values, and `_aw_focus_history` added. Domain-only meta stays as it is on staging.
- No `wp_postmeta` deletes. No changes to block 12750, attachments, term 1042, or any file.

Home is already in the post plan **798c41818b6b** as an update (see `dry-run-2026-12-09.md` item 1). A Home-only apply is not built yet.

## 8. Conflicts for the owner

No rule conflict (staging unchanged since 1 Nov). The owner has to decide two things before any write:

1. **Direction.** Take prod's 6 Dec Home (adds the hero paragraph, drops What's happening, From the Library and Guides), or keep staging's layout and only copy the meta. If staging's rebuild is meant to stay, edit Home on staging before the apply so it becomes a conflict, as the dry-run notes say.
2. **Advanced Ads.** Syncing Home does not change the ad blocks. On staging they show as ads; on prod they render nothing.

## 9. Commands for the owner (not run)

Use the post plan that includes Home. Re-plan first: prod changes continuously and the hash will change.

```bash
cd "/Users/abcom/Documents/GitHub/Animal Writes/.claude/worktrees/prod-staging-sync-d220fb"
bash tools/sync/prod-to-staging/sync.sh plan
```

Targeted backup (with the hash from the new plan, not 798c41818b6b):

```bash
bash tools/sync/prod-to-staging/sync.sh backup <NEW_HASH>
```

Apply only after the owner decides section 8 and the plan is re-checked:

```bash
bash tools/sync/prod-to-staging/sync.sh apply <NEW_HASH>
```

Verify the render (read-only):

```bash
curl -s https://staging.animalwrites.in/ | grep -c 'aw-ed-news'
curl -s https://staging.animalwrites.in/ | grep -c 'Animal Writes — yes'
```

If the owner wants Home alone, a Home-only apply and its backup need building first. Say so and I will build it.

## Notes

- The queries ran read-only on prod through `wp eval-file` (`deps.php`). I copied that script to `~/aw-sync-dryrun/deps.php` on the shared server, outside the web root. It can be removed.
- Revision timestamps on prod (3 and 6 Dec) are the basis for "prod changed". Revision content was not diffed.
